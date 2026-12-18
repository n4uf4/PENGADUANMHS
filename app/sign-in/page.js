import Link from 'next/link'
import { redirect } from 'next/navigation'
import AuthForm from '../../components/auth-form'
import { currentUser } from '../../lib/server-auth'

export default async function SignInPage() {
  const user = await currentUser()
  if (user) redirect(user.role === 'admin' ? '/admin' : '/dashboard')
  return <main className="auth-wrap">
    <section className="auth-story"><Link className="brand" href="/"><span className="brand-mark">RA</span> Ruang Aspirasi</Link><div><div className="eyebrow">Sistem Pengaduan Mahasiswa</div><h1>Masukan Anda, ditangani dengan lebih jelas.</h1><p>Masuk ke ruang pribadi untuk mengirim laporan dan melihat tindak lanjutnya.</p></div><div className="auth-aside-note">Layanan aspirasi civitas akademika</div></section>
    <section className="auth-form-side"><AuthForm mode="login" /></section>
  </main>
}
