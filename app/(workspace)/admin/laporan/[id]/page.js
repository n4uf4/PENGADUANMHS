import Link from 'next/link'
import { eq } from 'drizzle-orm'
import { ArrowLeft, Paperclip } from 'lucide-react'
import { notFound } from 'next/navigation'
import { addAdminResponse, archiveReport, updateReportStatus } from '../../../../actions/reports'
import { db } from '../../../../../lib/db'
import { arsip, fotoLaporan, kategori, laporan, user } from '../../../../../lib/db/schema'
import { requireAdmin } from '../../../../../lib/server-auth'

export default async function AdminReportDetail({ params }) {
  await requireAdmin()
  const { id: rawId } = await params
  const id = Number(rawId)
  if (!Number.isSafeInteger(id) || id <= 0) notFound()
  const [report] = await db.select({
    id: laporan.id, userId: laporan.userId, judul: laporan.judul, isi: laporan.isi,
    status: laporan.status, anonim: laporan.anonim, privat: laporan.privat,
    createdAt: laporan.createdAt, category: kategori.nama, studentName: user.name, nim: user.nim,
  }).from(laporan).leftJoin(kategori, eq(laporan.categoryId, kategori.id)).leftJoin(user, eq(laporan.userId, user.id)).where(eq(laporan.id, id)).limit(1)
  if (!report) notFound()
  const [archived] = await db.select({ id: arsip.id }).from(arsip).where(eq(arsip.reportId, id)).limit(1)
  const evidence = await db.select({ id: fotoLaporan.id, pathname: fotoLaporan.pathname, contentType: fotoLaporan.contentType }).from(fotoLaporan).where(eq(fotoLaporan.reportId, id))
  return <>
    <header className="page-heading"><div><Link className="muted" href="/admin"><ArrowLeft size={14} aria-hidden="true" /> Kembali ke inbox</Link><h1 style={{ marginTop: 12 }}>{report.judul}</h1><p>{report.category || 'Umum'} · {new Intl.DateTimeFormat('id-ID', { dateStyle: 'long' }).format(report.createdAt)}</p></div><span className={`status ${report.status === 'Menunggu' ? 'neutral' : ''}`}>{report.status}</span></header>
    <section className="section-card"><h2 className="section-title">Informasi laporan</h2><p className="detail-copy">{report.isi}</p><p className="muted">Pelapor: {report.anonim ? 'Anonim' : `${report.studentName || 'Mahasiswa'}${report.nim ? ` · ${report.nim}` : ''}`}{report.privat ? ' · Privat' : ''}</p></section>
    {evidence.length > 0 && <section className="section-card"><h2 className="section-title">Lampiran</h2>{evidence.map((file) => <p key={file.id}><a className="button ghost" href={`/api/file?pathname=${encodeURIComponent(file.pathname)}`}><Paperclip size={15} aria-hidden="true" /> Unduh lampiran ({file.contentType})</a></p>)}</section>}
    <section className="section-card"><h2 className="section-title">Perbarui status</h2><form action={updateReportStatus} className="form-grid"><input type="hidden" name="reportId" value={id} /><div className="field"><label htmlFor="status">Status laporan</label><select id="status" name="status" defaultValue={report.status}><option>Menunggu</option><option>Diproses</option><option>Selesai</option></select></div><div className="field" style={{ alignSelf: 'end' }}><button className="button primary" type="submit">Simpan status</button></div></form></section>
    <section className="section-card"><h2 className="section-title">Tulis tanggapan</h2><form action={addAdminResponse}><input type="hidden" name="reportId" value={id} /><div className="field"><label htmlFor="isi">Pesan untuk mahasiswa</label><textarea id="isi" name="isi" minLength={3} maxLength={5000} required /></div><button className="button primary" type="submit">Kirim tanggapan</button></form></section>
    <section className="section-card"><h2 className="section-title">Arsipkan laporan</h2>{archived ? <div className="notice">Laporan ini sudah diarsipkan.</div> : <form action={archiveReport}><input type="hidden" name="reportId" value={id} /><div className="field"><label htmlFor="keterangan">Catatan arsip <span className="muted">(opsional)</span></label><textarea id="keterangan" name="keterangan" maxLength={1000} /></div><button className="button" type="submit">Arsipkan</button></form>}</section>
  </>
}
