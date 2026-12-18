'use client'

import { useState } from 'react'
import { useRouter } from 'next/navigation'
import { authClient } from '../lib/auth-client'

export default function AuthForm({ mode }) {
  const router = useRouter()
  const isRegister = mode === 'register'
  const [pending, setPending] = useState(false)
  const [message, setMessage] = useState('')

  async function handleSubmit(event) {
    event.preventDefault()
    if (pending) return
    const form = new FormData(event.currentTarget)
    const nim = String(form.get('nim') || '').trim()
    const password = String(form.get('password') || '')
    setPending(true)
    setMessage('')
    try {
      const result = isRegister
        ? await authClient.signUp.email({
            email: `nim-${nim}@akun.ruangaspirasi.invalid`,
            password,
            name: String(form.get('name') || '').trim(),
            nim,
            noHp: String(form.get('noHp') || '').trim(),
          })
        : await fetch('/api/sign-in', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ identifier: String(form.get('identifier') || '').trim(), password }),
          }).then(async (response) => {
            const body = await response.json().catch(() => null)
            return response.ok ? { data: body } : { error: body }
          })
      if (result.error) throw new Error('Periksa kembali data yang dimasukkan.')
      router.push('/dashboard')
      router.refresh()
    } catch {
      setMessage('Periksa kembali data yang dimasukkan.')
    } finally {
      setPending(false)
    }
  }

  return (
    <form className="auth-form" onSubmit={handleSubmit}>
      <div className="eyebrow">Ruang Aspirasi Kampus</div>
      <h2>{isRegister ? 'Daftar sebagai mahasiswa' : 'Selamat datang kembali'}</h2>
      <p>{isRegister ? 'Buat akun untuk menyampaikan dan memantau laporan.' : 'Masuk untuk melihat perkembangan laporan Anda.'}</p>
      {message && <div className="form-message" role="alert">{message}</div>}
      {isRegister && <>
        <div className="field"><label htmlFor="name">Nama lengkap</label><input id="name" name="name" autoComplete="name" maxLength={120} required /></div>
        <div className="field"><label htmlFor="nim">NIM</label><input id="nim" name="nim" inputMode="numeric" pattern="[0-9]{9}" maxLength={9} autoComplete="username" required /><small>Masukkan 9 digit nomor induk mahasiswa.</small></div>
        <div className="field"><label htmlFor="noHp">Nomor HP <span className="muted">(opsional)</span></label><input id="noHp" name="noHp" type="tel" inputMode="numeric" pattern="[0-9]{10,15}" maxLength={15} autoComplete="tel" /></div>
      </>}
      {!isRegister && <div className="field"><label htmlFor="identifier">NIM</label><input id="identifier" name="identifier" autoComplete="username" maxLength={254} required /><small>Admin dapat masuk menggunakan email yang terdaftar.</small></div>}
      <div className="field"><label htmlFor="password">Kata sandi</label><input id="password" name="password" type="password" autoComplete={isRegister ? 'new-password' : 'current-password'} minLength={8} maxLength={128} required />{isRegister && <small>Gunakan minimal 8 karakter.</small>}</div>
      {isRegister && <p className="muted">Akun mahasiswa masuk dengan NIM. Untuk pemulihan sandi, hubungi admin kampus.</p>}
      <button className="button primary" type="submit" disabled={pending}>{pending ? 'Memproses…' : isRegister ? 'Buat akun' : 'Masuk'}</button>
      <p className="auth-switch">{isRegister ? 'Sudah punya akun?' : 'Belum punya akun?'}{' '}<a href={isRegister ? '/sign-in' : '/sign-up'}>{isRegister ? 'Masuk' : 'Daftar'}</a></p>
    </form>
  )
}
