'use server'

import { createHash } from 'node:crypto'
import { del, put } from '@vercel/blob'
import { and, desc, eq } from 'drizzle-orm'
import { revalidatePath } from 'next/cache'
import { redirect } from 'next/navigation'
import { db } from '../../lib/db'
import { arsip, fotoLaporan, kategori, laporan, tanggapan } from '../../lib/db/schema'
import { requireAdmin, requireUser } from '../../lib/server-auth'

function numberId(value) {
  const id = Number(value)
  return Number.isSafeInteger(id) && id > 0 ? id : null
}

export async function createReport(formData) {
  const user = await requireUser()
  const judul = String(formData.get('judul') || '').trim()
  const isi = String(formData.get('isi') || '').trim()
  const categoryIdValue = String(formData.get('categoryId') || '')
  const categoryId = categoryIdValue ? numberId(categoryIdValue) : null
  if (judul.length < 5 || judul.length > 180 || isi.length < 20 || isi.length > 10000) {
    throw new Error('Judul harus 5–180 karakter dan isi 20–10.000 karakter.')
  }
  if (categoryIdValue && !categoryId) throw new Error('Kategori tidak valid.')
  if (categoryId) {
    const [category] = await db.select({ id: kategori.id }).from(kategori).where(eq(kategori.id, categoryId)).limit(1)
    if (!category) throw new Error('Kategori tidak ditemukan.')
  }
  const files = formData.getAll('evidence').filter((file) => file instanceof File && file.size > 0)
  const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf']
  const totalBytes = files.reduce((total, file) => total + file.size, 0)
  if (files.length > 3 || totalBytes > 4 * 1024 * 1024 || files.some((file) => file.size > 4 * 1024 * 1024 || !allowedTypes.includes(file.type))) {
    throw new Error('Lampiran maksimal 3 file (JPEG, PNG, WebP, PDF) dengan total ukuran 4 MiB.')
  }
  const owner = createHash('sha256').update(user.id).digest('hex')
  const uploaded = []
  try {
    for (const file of files) {
      const safeName = file.name.replace(/[^a-zA-Z0-9._-]/g, '_').slice(0, 100).replace(/^\.+/, '') || 'lampiran'
      const blob = await put(`report-evidence/${owner}/${Date.now()}-${safeName}`, file, {
        access: 'private',
        contentType: file.type,
        addRandomSuffix: true,
        allowOverwrite: false,
      })
      uploaded.push({ pathname: blob.pathname, contentType: file.type })
    }
    await db.transaction(async (tx) => {
      const [created] = await tx.insert(laporan).values({
        userId: user.id,
        judul,
        isi,
        categoryId,
        anonim: formData.get('anonim') === 'on',
        privat: formData.get('privat') === 'on',
      }).returning({ id: laporan.id })
      if (uploaded.length) await tx.insert(fotoLaporan).values(uploaded.map((file) => ({ reportId: created.id, ...file })))
    })
  } catch (error) {
    if (uploaded.length) await del(uploaded.map((file) => file.pathname)).catch(() => {})
    console.error('Unable to save report', error)
    throw new Error('Laporan belum dapat disimpan. Silakan coba lagi.')
  }
  revalidatePath('/dashboard')
  redirect('/dashboard?submitted=1')
}

export async function updatePendingReport(formData) {
  const user = await requireUser()
  const reportId = numberId(formData.get('reportId'))
  const judul = String(formData.get('judul') || '').trim()
  const isi = String(formData.get('isi') || '').trim()
  const categoryIdValue = String(formData.get('categoryId') || '')
  const categoryId = categoryIdValue ? numberId(categoryIdValue) : null
  if (!reportId || judul.length < 5 || judul.length > 180 || isi.length < 20 || isi.length > 10000) {
    throw new Error('Laporan atau isi form tidak valid.')
  }
  if (categoryIdValue && !categoryId) throw new Error('Kategori tidak valid.')
  if (categoryId) {
    const [category] = await db.select({ id: kategori.id }).from(kategori).where(eq(kategori.id, categoryId)).limit(1)
    if (!category) throw new Error('Kategori tidak ditemukan.')
  }
  const [updated] = await db.update(laporan).set({
    judul,
    isi,
    categoryId,
    anonim: formData.get('anonim') === 'on',
    privat: formData.get('privat') === 'on',
    updatedAt: new Date(),
  }).where(and(eq(laporan.id, reportId), eq(laporan.userId, user.id), eq(laporan.status, 'Menunggu'))).returning({ id: laporan.id })
  if (!updated) throw new Error('Laporan tidak ditemukan atau sudah diproses.')
  revalidatePath('/dashboard')
  revalidatePath(`/laporan/${reportId}`)
  redirect(`/laporan/${reportId}`)
}

export async function updateReportStatus(formData) {
  await requireAdmin()
  const reportId = numberId(formData.get('reportId'))
  const status = String(formData.get('status') || '')
  if (!reportId || !['Menunggu', 'Diproses', 'Selesai'].includes(status)) throw new Error('Pembaruan laporan tidak valid.')
  await db.update(laporan).set({ status, updatedAt: new Date() }).where(eq(laporan.id, reportId))
  revalidatePath('/admin')
  revalidatePath(`/admin/laporan/${reportId}`)
  revalidatePath('/dashboard')
}

export async function addAdminResponse(formData) {
  const admin = await requireAdmin()
  const reportId = numberId(formData.get('reportId'))
  const isi = String(formData.get('isi') || '').trim()
  if (!reportId || isi.length < 3 || isi.length > 5000) throw new Error('Tanggapan harus 3–5.000 karakter.')
  const [report] = await db.select({ id: laporan.id }).from(laporan).where(eq(laporan.id, reportId)).limit(1)
  if (!report) throw new Error('Laporan tidak ditemukan.')
  await db.insert(tanggapan).values({ reportId, adminId: admin.id, isi })
  revalidatePath(`/admin/laporan/${reportId}`)
  revalidatePath(`/laporan/${reportId}`)
}

export async function archiveReport(formData) {
  const admin = await requireAdmin()
  const reportId = numberId(formData.get('reportId'))
  const keterangan = String(formData.get('keterangan') || '').trim().slice(0, 1000)
  if (!reportId) throw new Error('Laporan tidak valid.')
  const [report] = await db.select({ id: laporan.id }).from(laporan).where(eq(laporan.id, reportId)).limit(1)
  if (!report) throw new Error('Laporan tidak ditemukan.')
  const [existing] = await db.select({ id: arsip.id }).from(arsip).where(eq(arsip.reportId, reportId)).limit(1)
  if (!existing) await db.insert(arsip).values({ reportId, archivedBy: admin.id, keterangan: keterangan || null })
  revalidatePath('/admin')
  revalidatePath('/admin/arsip')
  redirect('/admin')
}

export async function deletePendingReport(formData) {
  const user = await requireUser()
  const reportId = numberId(formData.get('reportId'))
  if (!reportId) throw new Error('Laporan tidak valid.')
  const [ownedReport] = await db.select({ id: laporan.id }).from(laporan).where(and(eq(laporan.id, reportId), eq(laporan.userId, user.id), eq(laporan.status, 'Menunggu'))).limit(1)
  if (!ownedReport) redirect('/dashboard')
  const attachmentRows = await db.select({ pathname: fotoLaporan.pathname }).from(fotoLaporan).where(eq(fotoLaporan.reportId, reportId))
  const deleted = await db.transaction(async (tx) => {
    const [owned] = await tx.select({ id: laporan.id }).from(laporan).where(and(eq(laporan.id, reportId), eq(laporan.userId, user.id), eq(laporan.status, 'Menunggu'))).limit(1)
    if (!owned) return false
    await tx.delete(fotoLaporan).where(eq(fotoLaporan.reportId, reportId))
    await tx.delete(laporan).where(eq(laporan.id, reportId))
    return true
  })
  if (deleted && attachmentRows.length) await del(attachmentRows.map((file) => file.pathname)).catch((error) => console.error('Unable to delete report evidence', error))
  revalidatePath('/dashboard')
  redirect('/dashboard')
}

export async function getUserReports() {
  const user = await requireUser()
  return db.select({
    id: laporan.id,
    judul: laporan.judul,
    status: laporan.status,
    anonim: laporan.anonim,
    privat: laporan.privat,
    createdAt: laporan.createdAt,
    category: kategori.nama,
  }).from(laporan)
    .leftJoin(kategori, eq(laporan.categoryId, kategori.id))
    .where(eq(laporan.userId, user.id))
    .orderBy(desc(laporan.createdAt))
}
