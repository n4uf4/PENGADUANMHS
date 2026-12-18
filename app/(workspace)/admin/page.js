import Link from 'next/link'
import { and, desc, eq, notInArray } from 'drizzle-orm'
import { ArrowRight, Inbox } from 'lucide-react'
import { db } from '../../../lib/db'
import { arsip, kategori, laporan, user } from '../../../lib/db/schema'
import { requireAdmin } from '../../../lib/server-auth'
import { getAdminOverview } from '../../actions/admin'

export default async function AdminDashboard() {
  await requireAdmin()
  const overview = await getAdminOverview()
  const archivedIds = db.select({ id: arsip.reportId }).from(arsip)
  const reports = await db.select({
    id: laporan.id,
    judul: laporan.judul,
    status: laporan.status,
    anonim: laporan.anonim,
    privat: laporan.privat,
    createdAt: laporan.createdAt,
    studentName: user.name,
    nim: user.nim,
    category: kategori.nama,
  }).from(laporan)
    .leftJoin(user, eq(laporan.userId, user.id))
    .leftJoin(kategori, eq(laporan.categoryId, kategori.id))
    .where(notInArray(laporan.id, archivedIds))
    .orderBy(desc(laporan.createdAt))
    .limit(100)
  return <>
    <header className="page-heading"><div><div className="eyebrow">Meja pengelola</div><h1>Ringkasan laporan</h1><p>Prioritaskan laporan yang menunggu dan jaga tindak lanjut tetap tercatat.</p></div><Link className="button ghost" href="/admin/arsip">Lihat arsip <ArrowRight size={16} aria-hidden="true" /></Link></header>
    <section className="stat-grid" aria-label="Ringkasan status"><article className="stat-card"><span>Aktif</span><strong>{overview.total}</strong></article><article className="stat-card"><span>Menunggu</span><strong>{overview.waiting}</strong></article><article className="stat-card"><span>Selesai</span><strong>{overview.completed}</strong></article></section>
    <section className="section-card"><h2 className="section-title"><span>Inbox laporan</span><span className="muted">Terbaru lebih dulu</span></h2>
      {reports.length ? <div className="table-wrap"><table><thead><tr><th>Laporan</th><th>Pelapor</th><th>Kategori</th><th>Status</th><th></th></tr></thead><tbody>{reports.map((report) => <tr key={report.id}><td><strong>{report.judul}</strong><br /><span className="muted">{new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' }).format(report.createdAt)}{report.privat ? ' · Privat' : ''}</span></td><td>{report.anonim ? 'Anonim' : report.studentName || 'Mahasiswa'}<br /><span className="muted">{report.anonim ? 'Identitas disamarkan' : report.nim || ''}</span></td><td>{report.category || 'Umum'}</td><td><span className={`status ${report.status === 'Menunggu' ? 'neutral' : ''}`}>{report.status}</span></td><td><Link className="button ghost" href={`/admin/laporan/${report.id}`} aria-label={`Buka ${report.judul}`}><ArrowRight size={16} aria-hidden="true" /></Link></td></tr>)}</tbody></table></div> : <div className="notice"><Inbox size={18} aria-hidden="true" /> Belum ada laporan masuk.</div>}
    </section>
  </>
}
