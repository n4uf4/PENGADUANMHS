import Link from 'next/link'
import { and, count, eq } from 'drizzle-orm'
import { ArrowRight, FilePlus2 } from 'lucide-react'
import { db } from '../../../lib/db'
import { laporan, user as users } from '../../../lib/db/schema'
import { requireUser } from '../../../lib/server-auth'
import { getUserReports } from '../../actions/reports'

function Status({ value }) {
  return <span className={`status ${value === 'Menunggu' ? 'neutral' : ''}`}>{value}</span>
}

export default async function StudentDashboard({ searchParams }) {
  const query = await searchParams
  const user = await requireUser()
  if (user.role === 'admin') {
    const { redirect } = await import('next/navigation')
    redirect('/admin')
  }
  const reports = await getUserReports()
  const [adminAccount] = await db.select({ id: users.id }).from(users).where(eq(users.role, 'admin')).limit(1)
  const [totalResult] = await db.select({ value: count() }).from(laporan).where(eq(laporan.userId, user.id))
  const [waitingResult] = await db.select({ value: count() }).from(laporan).where(and(eq(laporan.userId, user.id), eq(laporan.status, 'Menunggu')))
  const [doneResult] = await db.select({ value: count() }).from(laporan).where(and(eq(laporan.userId, user.id), eq(laporan.status, 'Selesai')))
  return <>
    <header className="page-heading"><div><div className="eyebrow">Ruang mahasiswa</div><h1>Selamat datang, {user.name.split(' ')[0]}</h1><p>Semua laporan dan perkembangannya ada di sini.</p></div><Link className="button primary" href="/laporan/baru"><FilePlus2 size={16} aria-hidden="true" /> Buat laporan</Link></header>
    {query?.submitted === '1' && <div className="form-message success" role="status">Laporan Anda berhasil dikirim.</div>}
    <section className="stat-grid" aria-label="Ringkasan laporan"><article className="stat-card"><span>Total laporan</span><strong>{totalResult?.value || 0}</strong></article><article className="stat-card"><span>Menunggu tindak lanjut</span><strong>{waitingResult?.value || 0}</strong></article><article className="stat-card"><span>Selesai</span><strong>{doneResult?.value || 0}</strong></article></section>
    {!adminAccount && <section className="notice" style={{ marginBottom: 18 }}>Belum ada administrator. <Link href="/bootstrap-admin" style={{ color: 'var(--primary)', fontWeight: 700 }}>Aktifkan pengelola pertama</Link> menggunakan token bootstrap.</section>}
    <section className="section-card"><h2 className="section-title">Riwayat laporan <span className="muted">{reports.length} laporan</span></h2>
      {reports.length ? <div className="report-list">{reports.map((report) => <article className="report-row" key={report.id}><div><h3><Link href={`/laporan/${report.id}`}>{report.judul}</Link></h3><p>{report.category || 'Umum'} · {new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' }).format(report.createdAt)}{report.anonim ? ' · Anonim' : ''}</p></div><div className="report-actions"><Status value={report.status} /><Link className="button ghost" href={`/laporan/${report.id}`} aria-label={`Lihat ${report.judul}`}><ArrowRight size={16} aria-hidden="true" /></Link></div></article>)}</div> : <div className="notice">Belum ada laporan. Mulai dengan menceritakan hal yang perlu diperbaiki di kampus.</div>}
    </section>
  </>
}
