import Link from 'next/link'
import { and, asc, eq } from 'drizzle-orm'
import { ArrowLeft, Paperclip } from 'lucide-react'
import { notFound } from 'next/navigation'
import { deletePendingReport } from '../../../actions/reports'
import { db } from '../../../../lib/db'
import { arsip, kategori, laporan, tanggapan, user, fotoLaporan } from '../../../../lib/db/schema'
import { requireUser } from '../../../../lib/server-auth'

export default async function ReportDetailPage({ params }) {
  const { id: rawId } = await params
  const id = Number(rawId)
  if (!Number.isSafeInteger(id) || id <= 0) notFound()
  const current = await requireUser()
  const [report] = await db.select({
    id: laporan.id,
    userId: laporan.userId,
    judul: laporan.judul,
    isi: laporan.isi,
    status: laporan.status,
    anonim: laporan.anonim,
    privat: laporan.privat,
    createdAt: laporan.createdAt,
    category: kategori.nama,
    studentName: user.name,
    nim: user.nim,
  }).from(laporan).leftJoin(kategori, eq(laporan.categoryId, kategori.id)).leftJoin(user, eq(laporan.userId, user.id)).where(eq(laporan.id, id)).limit(1)
  if (!report || (current.role !== 'admin' && report.userId !== current.id)) notFound()
  const [archived] = await db.select({ id: arsip.id }).from(arsip).where(eq(arsip.reportId, id)).limit(1)
  const replies = await db.select({ id: tanggapan.id, isi: tanggapan.isi, createdAt: tanggapan.createdAt, adminName: user.name }).from(tanggapan).leftJoin(user, eq(tanggapan.adminId, user.id)).where(eq(tanggapan.reportId, id)).orderBy(asc(tanggapan.createdAt))
  const evidence = await db.select({ id: fotoLaporan.id, pathname: fotoLaporan.pathname, contentType: fotoLaporan.contentType }).from(fotoLaporan).where(eq(fotoLaporan.reportId, id))
  return <>
    <header className="page-heading"><div><Link className="muted" href={current.role === 'admin' ? '/admin' : '/dashboard'}><ArrowLeft size={14} aria-hidden="true" /> Kembali</Link><h1 style={{ marginTop: 12 }}>{report.judul}</h1><p>{report.category || 'Umum'} · {new Intl.DateTimeFormat('id-ID', { dateStyle: 'long' }).format(report.createdAt)}</p></div><span className={`status ${report.status === 'Menunggu' ? 'neutral' : ''}`}>{report.status}</span></header>
    {archived && <div className="notice" style={{ marginBottom: 18 }}>Laporan ini berada di arsip pengelola.</div>}
    <section className="section-card"><h2 className="section-title">Detail laporan</h2><p className="detail-copy">{report.isi}</p><p className="muted">Dikirim oleh {report.anonim ? 'Anonim' : `${report.studentName || 'Mahasiswa'}${report.nim ? ` · ${report.nim}` : ''}`}{report.privat ? ' · Privat' : ''}</p>
      {evidence.length > 0 && <div><h3>Lampiran</h3>{evidence.map((file) => <p key={file.id}><a className="button ghost" href={`/api/file?pathname=${encodeURIComponent(file.pathname)}`}><Paperclip size={15} aria-hidden="true" /> Unduh lampiran ({file.contentType})</a></p>)}</div>}
      {current.role !== 'admin' && report.status === 'Menunggu' && <div className="hero-actions"><Link className="button ghost" href={`/laporan/${id}/edit`}>Ubah laporan</Link><form action={deletePendingReport}><input type="hidden" name="reportId" value={id} /><button className="button danger" type="submit">Hapus laporan</button></form></div>}
    </section>
    <section className="section-card"><h2 className="section-title">Tindak lanjut</h2>{replies.length ? replies.map((reply) => <article className="timeline-item" key={reply.id}><strong>{reply.adminName || 'Pengelola'}</strong><span className="muted"> · {new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' }).format(reply.createdAt)}</span><p>{reply.isi}</p></article>) : <div className="notice">Belum ada tanggapan dari pengelola.</div>}</section>
  </>
}
