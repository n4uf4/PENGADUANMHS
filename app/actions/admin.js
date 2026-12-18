'use server'

import { timingSafeEqual } from 'node:crypto'
import { eq, sql } from 'drizzle-orm'
import { revalidatePath } from 'next/cache'
import { redirect } from 'next/navigation'
import { db } from '../../lib/db'
import { user } from '../../lib/db/schema'
import { currentUser, requireUser } from '../../lib/server-auth'

export async function bootstrapFirstAdmin(previousState, formData) {
  const current = await requireUser()
  const provided = String(formData.get('token') || '')
  const expected = process.env.ADMIN_BOOTSTRAP_TOKEN || ''
  const providedBuffer = Buffer.from(provided)
  const expectedBuffer = Buffer.from(expected)
  if (!expected || providedBuffer.length !== expectedBuffer.length || !timingSafeEqual(providedBuffer, expectedBuffer)) {
    return { error: 'Token tidak valid atau bootstrap tidak tersedia.' }
  }

  try {
    await db.transaction(async (tx) => {
      await tx.execute(sql`SELECT pg_advisory_xact_lock(734821)`)
      const [existingAdmin] = await tx.select({ id: user.id }).from(user).where(eq(user.role, 'admin')).limit(1)
      if (existingAdmin) throw new Error('Administrator sudah diatur.')
      await tx.update(user).set({ role: 'admin', updatedAt: new Date() }).where(eq(user.id, current.id))
    })
  } catch (error) {
    console.error('Administrator bootstrap rejected', error)
    return { error: 'Administrator sudah diaktifkan atau aktivasi tidak dapat dilakukan.' }
  }

  revalidatePath('/dashboard')
  revalidatePath('/admin')
  redirect('/admin')
}

export async function getAdminOverview() {
  const admin = await currentUser()
  if (!admin || admin.role !== 'admin') return null
  const result = await db.execute(sql`
    SELECT
      count(*)::int AS total,
      count(*) FILTER (WHERE l.status = 'Menunggu')::int AS waiting,
      count(*) FILTER (WHERE l.status = 'Diproses')::int AS in_progress,
      count(*) FILTER (WHERE l.status = 'Selesai')::int AS completed
    FROM laporan l
    WHERE NOT EXISTS (SELECT 1 FROM arsip a WHERE a."reportId" = l.id)
  `)
  return result.rows[0] || { total: 0, waiting: 0, in_progress: 0, completed: 0 }
}
