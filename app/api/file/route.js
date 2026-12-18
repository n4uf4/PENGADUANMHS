import { get } from '@vercel/blob'
import { eq } from 'drizzle-orm'
import { NextResponse } from 'next/server'
import { auth } from '../../../lib/auth'
import { db } from '../../../lib/db'
import { fotoLaporan, laporan } from '../../../lib/db/schema'

export async function GET(request) {
  try {
    const session = await auth.api.getSession({ headers: request.headers })
    if (!session?.user) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 })
    const pathname = new URL(request.url).searchParams.get('pathname')
    if (!pathname || pathname.length > 512) return new NextResponse('Not found', { status: 404 })
    const [attachment] = await db.select({ pathname: fotoLaporan.pathname, reportOwner: laporan.userId })
      .from(fotoLaporan).innerJoin(laporan, eq(fotoLaporan.reportId, laporan.id))
      .where(eq(fotoLaporan.pathname, pathname)).limit(1)
    if (!attachment || (session.user.role !== 'admin' && attachment.reportOwner !== session.user.id)) {
      return new NextResponse('Not found', { status: 404 })
    }
    const file = await get(attachment.pathname, { access: 'private' })
    if (!file) return new NextResponse('Not found', { status: 404 })
    const filename = attachment.pathname.split('/').pop().replace(/[^a-zA-Z0-9._-]/g, '_')
    return new Response(file.stream, {
      headers: {
        'Content-Type': file.blob.contentType,
        'Content-Disposition': `attachment; filename="${filename}"`,
        'Cache-Control': 'private, no-store',
        'X-Content-Type-Options': 'nosniff',
      },
    })
  } catch (error) {
    console.error('Error retrieving private report evidence', error)
    return NextResponse.json({ error: 'File unavailable' }, { status: 500 })
  }
}
