'use client'

import { useState } from 'react'
import { useRouter } from 'next/navigation'
import { LogOut } from 'lucide-react'
import { authClient } from '../lib/auth-client'

export default function SignOutButton() {
  const router = useRouter()
  const [pending, setPending] = useState(false)
  async function signOut() {
    setPending(true)
    await authClient.signOut()
    router.replace('/sign-in')
    router.refresh()
  }
  return <button className="button ghost" type="button" onClick={signOut} disabled={pending}><LogOut size={16} aria-hidden="true" />{pending ? 'Keluar…' : 'Keluar'}</button>
}
