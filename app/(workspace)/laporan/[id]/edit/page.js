import Link from 'next/link'
import { desc, eq } from 'drizzle-orm'
import { ArrowLeft } from 'lucide-react'
import { notFound, redirect } from 'next/navigation'
import { updatePendingReport } from '../../../../actions/reports'
import { db } from '../../../../../lib/db'
import { kategori, laporan } from '../../../../../lib/db/schema'
import { requireUser } from '../../../../../lib/server-auth'

export default async function EditReportPage({ params }) {
  const user = await requireUser()
  if (user.role === 'admin') redirect('/admin')
  const { id: rawId } = await params
  const id = Number(rawId)
  if (!Number.isSafeInteger(id) || id <= 0) notFound()
  const [report] = await db.select().from(laporan).where(eq(laporan.id, id)).limit(1)
  if (!report || report.userId !== user.id || report.status !== 'Menunggu') notFound()
  const categories = await db.select().from(kategori).orderBy(desc(kategori.nama))
  return <>
    <header className="page-heading"><div><Link className="muted" href={`/laporan/${id}`}><ArrowLeft size={14} aria-hidden="true" /> Kembali ke laporan</Link><h1 style={{ marginTop: 12 }}>Ubah laporan</h1><p>Perubahan hanya tersedia sebelum laporan mulai diproses.</p></div></header>
    <section className="section-card"><form action={updatePendingReport}>
      <input type="hidden" name="reportId" value={id} />
      <div className="form-grid">
        <div className="field"><label htmlFor="judul">Judul laporan</label><input id="judul" name="judul" minLength={5} maxLength={180} defaultValue={report.judul} required /></div>
        <div className="field"><label htmlFor="categoryId">Kategori</label><select id="categoryId" name="categoryId" defaultValue={report.categoryId || ''}><option value="">Pilih kategori</option>{categories.map((category) => <option key={category.id} value={category.id}>{category.nama}</option>)}</select></div>
        <div className="field full"><label htmlFor="isi">Detail laporan</label><textarea id="isi" name="isi" minLength={20} maxLength={10000} defaultValue={report.isi} required /><small>20–10.000 karakter.</small></div>
      </div>
      <label className="checkbox-line"><input type="checkbox" name="anonim" defaultChecked={report.anonim} /><span><strong>Samarkan nama saya</strong><br />Nama tidak ditampilkan pada tampilan laporan pengelola.</span></label>
      <label className="checkbox-line"><input type="checkbox" name="privat" defaultChecked={report.privat} /><span><strong>Laporan privat</strong><br />Batasi laporan agar hanya Anda dan pengelola yang dapat melihatnya.</span></label>
      <div className="hero-actions"><button className="button primary" type="submit">Simpan perubahan</button><Link className="button ghost" href={`/laporan/${id}`}>Batal</Link></div>
    </form></section>
  </>
}
