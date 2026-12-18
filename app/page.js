import Link from 'next/link'
import { ArrowRight, ClipboardList, Eye, ShieldCheck } from 'lucide-react'
import { currentUser } from '../lib/server-auth'

export default async function HomePage() {
  const user = await currentUser()
  if (user) {
    const { redirect } = await import('next/navigation')
    redirect(user.role === 'admin' ? '/admin' : '/dashboard')
  }
  return <main>
    <div className="shell">
      <header className="topbar">
        <Link className="brand" href="/"><span className="brand-mark"><ClipboardList size={21} aria-hidden="true" /></span> Ruang Aspirasi</Link>
        <nav className="nav-links" aria-label="Navigasi utama"><a className="nav-about" href="#alur">Cara kerja</a><Link href="/sign-in">Masuk</Link><Link className="button primary" href="/sign-up">Buat akun <ArrowRight size={16} aria-hidden="true" /></Link></nav>
      </header>
      <section className="hero">
        <div>
          <div className="eyebrow"><span className="status" /> Layanan aspirasi mahasiswa</div>
          <h1>Suara kampus dimulai dari <span style={{ color: 'var(--primary)' }}>satu laporan.</span></h1>
          <p>Sampaikan kendala akademik, fasilitas, atau layanan kampus melalui satu ruang yang tertata. Pantau setiap tindak lanjut dengan jelas dan aman.</p>
          <div className="hero-actions"><Link className="button primary" href="/sign-up">Sampaikan aspirasi <ArrowRight size={16} aria-hidden="true" /></Link><Link className="button ghost" href="/sign-in">Lacak laporan</Link></div>
        </div>
        <aside className="hero-panel" aria-label="Contoh tampilan tindak lanjut laporan">
          <div className="panel-kicker">Ruang tindak lanjut</div>
          <div className="mock-ticket"><div className="status">Diproses</div><h3>Perbaikan akses Wi-Fi gedung kuliah</h3><p>Fasilitas · Diperbarui hari ini</p></div>
          <div className="mock-ticket"><div className="status neutral">Menunggu</div><h3>Ruang aspirasi, tanpa kehilangan konteks</h3><p>Identitas dapat disamarkan pada laporan.</p></div>
        </aside>
      </section>
      <section className="steps" id="alur" aria-label="Alur pengaduan">
        <article className="step-card"><ClipboardList className="step-icon" size={22} aria-hidden="true" /><h2>Ceritakan masalahnya</h2><p>Pilih kategori dan jelaskan situasi dengan cukup detail agar mudah ditindaklanjuti.</p></article>
        <article className="step-card"><Eye className="step-icon" size={22} aria-hidden="true" /><h2>Pantau status</h2><p>Lihat perkembangan laporan dari menunggu hingga selesai langsung dari akun Anda.</p></article>
        <article className="step-card"><ShieldCheck className="step-icon" size={22} aria-hidden="true" /><h2>Privasi terjaga</h2><p>Gunakan opsi anonim dan privat untuk mengatur bagaimana laporan ditampilkan.</p></article>
      </section>
      <footer className="site-footer">Ruang Aspirasi · Sistem Pengaduan Mahasiswa</footer>
    </div>
  </main>
}
