import Link from 'next/link'
import { desc } from 'drizzle-orm'
import { ArrowLeft } from 'lucide-react'
import { createReport } from '../../../actions/reports'
import { db } from '../../../../lib/db'
import { kategori } from '../../../../lib/db/schema'
import { requireUser } from '../../../../lib/server-auth'

export default async function NewReportPage() {
  const user = await requireUser()
  if (user.role === 'admin') {
    const { redirect } = await import('next/navigation')
    redirect('/admin')
  }
  const categories = await db.select().from(kategori).orderBy(desc(kategori.nama))
  return <>
    <header className="page-heading"><div><Link className="muted" href="/dashboard"><ArrowLeft size={14} aria-hidden="true" /> Kembali ke ringkasan</Link><h1 style={{ marginTop: 12 }}>Sampaikan aspirasi</h1><p>Berikan informasi yang jelas agar laporan dapat ditindaklanjuti.</p></div></header>
    <section className="section-card">
      <form action={createReport}>
        <div className="form-grid">
          <div className="field"><label htmlFor="judul">Judul laporan</label><input id="judul" name="judul" minLength={5} maxLength={180} required placeholder="Contoh: Lampu koridor gedung B mati" /></div>
          <div className="field"><label htmlFor="categoryId">Kategori</label><select id="categoryId" name="categoryId" defaultValue=""><option value="">Pilih kategori</option>{categories.map((category) => <option key={category.id} value={category.id}>{category.nama}</option>)}</select></div>
          <div className="field full"><label htmlFor="isi">Ceritakan detailnya</label><textarea id="isi" name="isi" minLength={20} maxLength={10000} required placeholder="Jelaskan lokasi, waktu, dan dampaknya supaya tim kampus dapat memahami situasinya." /><small>20–10.000 karakter.</small></div>
          <div className="field full"><label htmlFor="evidence">Lampiran bukti <span className="muted">(opsional)</span></label><input id="evidence" name="evidence" type="file" accept="image/jpeg,image/png,image/webp,application/pdf" multiple /><small>Maksimal 3 file, total 4 MiB. Lampiran disimpan privat dan hanya dapat dilihat oleh Anda serta pengelola.</small></div>
        </div>
        <label className="checkbox-line"><input type="checkbox" name="anonim" /><span><strong>Samarkan nama saya</strong><br />Nama tidak ditampilkan pada tampilan laporan pengelola.</span></label>
        <label className="checkbox-line"><input type="checkbox" name="privat" /><span><strong>Laporan privat</strong><br />Batasi laporan agar hanya Anda dan pengelola yang dapat melihatnya.</span></label>
        <div className="hero-actions"><button className="button primary" type="submit">Kirim laporan</button><Link className="button ghost" href="/dashboard">Batal</Link></div>
      </form>
    </section>
  </>
}
