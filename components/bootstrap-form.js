'use client'

import { useActionState } from 'react'
import { bootstrapFirstAdmin } from '../app/actions/admin'

export default function BootstrapForm() {
  const [state, action, pending] = useActionState(bootstrapFirstAdmin, { error: '' })
  return <form action={action} className="section-card">
    <h2 className="section-title">Aktivasi administrator pertama</h2>
    <p className="muted">Ketik token bootstrap yang disimpan di konfigurasi server. Akun ini akan menjadi satu-satunya administrator awal.</p>
    {state?.error && <div className="form-message" role="alert">{state.error}</div>}
    <div className="field"><label htmlFor="token">Token aktivasi</label><input id="token" name="token" type="password" autoComplete="off" minLength={32} required /></div>
    <button className="button primary" type="submit" disabled={pending}>{pending ? 'Memverifikasi…' : 'Aktifkan akun administrator'}</button>
  </form>
}
