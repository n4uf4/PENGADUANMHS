import Link from 'next/link'
import { redirect } from 'next/navigation'
import AuthForm from '../../components/auth-form'
import { currentUser } from '../../lib/server-auth'

export default async function SignUpPage() {
  const user = await currentUser()
  if (user) redirect(user.role === 'admin' ? '/admin' : '/dashboard')
  return <main className="auth-wrap">
    <section className="auth-story"><Link className="brand" href="/"><span className="brand-mark">RA</span> Ruang Aspirasi</Link><div><div className="eyebrow">Suara Anda berarti</div><h1>Mulai dengan menyampaikan apa yang perlu diperbaiki.</h1><p>Akun mahasiswa digunakan untuk mengirim laporan dan menjaga riwayat tindak lanjut tetap mudah ditemukan.</p></div><div className="auth-aside-note">Akun baru otomatis memiliki akses mahasiswa.</div></section>
    <section className="auth-form-side"><AuthForm mode="register" /></section>
  </main>
}
