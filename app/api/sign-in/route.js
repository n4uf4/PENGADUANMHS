import { eq } from 'drizzle-orm'
import { NextResponse } from 'next/server'
import { auth } from '../../../lib/auth'
import { db } from '../../../lib/db'
import { user } from '../../../lib/db/schema'

const invalidCredentials = () => NextResponse.json({ message: 'Kredensial tidak valid.' }, { status: 401 })

export async function POST(request) {
  let payload
  try {
    payload = await request.json()
  } catch {
    return invalidCredentials()
  }

  const identifier = typeof payload?.identifier === 'string' ? payload.identifier.trim() : ''
  const password = typeof payload?.password === 'string' ? payload.password : ''
  if (!identifier || identifier.length > 254 || !password || password.length > 128) {
    return invalidCredentials()
  }

  let email
  if (/^[0-9]{9}$/.test(identifier)) {
    const [account] = await db
      .select({ email: user.email })
      .from(user)
      .where(eq(user.nim, identifier))
      .limit(1)
    email = account?.email || `nim-${identifier}@akun.ruangaspirasi.invalid`
  } else if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(identifier)) {
    const [account] = await db
      .select({ email: user.email, role: user.role })
      .from(user)
      .where(eq(user.email, identifier.toLowerCase()))
      .limit(1)
    email = account?.role === 'admin' ? account.email : 'not-a-user@akun.ruangaspirasi.invalid'
  } else {
    return invalidCredentials()
  }

  const response = await auth.api.signInEmail({
    body: { email, password },
    headers: request.headers,
    asResponse: true,
  })

  if (!response.ok) return invalidCredentials()
  return response
}
