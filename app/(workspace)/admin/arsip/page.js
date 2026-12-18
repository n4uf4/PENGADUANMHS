import Link from 'next/link'
import { desc, eq } from 'drizzle-orm'
import { ArrowLeft } from 'lucide-react'
import { db } from '../../../../lib/db'
import { arsip, laporan } from '../../../../lib/db/schema'
import { requireAdmin } from '../../../../lib/server-auth'

export default async function ArchivePage() {
  await requireAdmin()
  const rows = await db.select({ id: laporan.id, judul: laporan.judul, status: laporan.status, note: arsip.keterangan, archivedAt: arsip.createdAt }).from(arsip).innerJoin(laporan, eq(arsip.reportId, laporan.id)).orderBy(desc(arsip.createdAt)).limit(100)
  return <>
    <header className="page-heading"><div><Link className="muted" href="/admin"><ArrowLeft size={14} aria-hidden="true" /> Kembali ke inbox</Link><h1 style={{ marginTop: 12 }}>Arsip laporan</h1><p>Catatan yang sudah disimpan oleh pengelola.</p></div></header>
    <section className="section-card">{rows.length ? <div className="report-list">{rows.map((row) => <article className="report-row" key={row.id}><div><h3><Link href={`/admin/laporan/${row.id}`}>{row.judul}</Link></h3><p>{row.note || 'Tanpa catatan'} · {new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium' }).format(row.archivedAt)}</p></div><div className="report-actions"><span className="status neutral">{row.status}</span><Link className="button ghost" href={`/admin/laporan/${row.id}`}>Buka</Link></div></article>)}</div> : <div className="notice">Belum ada laporan yang diarsipkan.</div>}</section>
  </>
}
