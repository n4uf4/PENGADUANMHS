import Link from 'next/link'
import { Archive, ClipboardList, FilePlus2, LayoutDashboard, Shield } from 'lucide-react'
import { requireUser } from '../../lib/server-auth'
import SignOutButton from '../../components/sign-out-button'

export default async function WorkspaceLayout({ children }) {
  const user = await requireUser()
  const admin = user.role === 'admin'
  const landingPath = admin ? '/admin' : '/dashboard'
  return <div className="workspace">
    <aside className="sidebar">
      <Link className="brand" href={landingPath}><span className="brand-mark"><ClipboardList size={21} aria-hidden="true" /></span> Ruang Aspirasi</Link>
      <nav className="side-nav" aria-label="Menu utama">
        <Link href={landingPath}><LayoutDashboard size={17} aria-hidden="true" /> Ringkasan</Link>
        {admin ? <><Link href="/admin"><ClipboardList size={17} aria-hidden="true" /> Semua laporan</Link><Link href="/admin/arsip"><Archive size={17} aria-hidden="true" /> Arsip</Link></> : <><Link href="/dashboard"><ClipboardList size={17} aria-hidden="true" /> Laporan saya</Link><Link href="/laporan/baru"><FilePlus2 size={17} aria-hidden="true" /> Buat laporan</Link></>}
      </nav>
      <div className="side-bottom"><div className="side-user"><strong>{user.name}</strong><span>{admin ? 'Administrator' : `Mahasiswa${user.nim ? ` · ${user.nim}` : ''}`}</span></div><SignOutButton /></div>
    </aside>
    <main className="workspace-main"><div className="mobile-topbar"><Link className="brand" href={landingPath}><span className="brand-mark"><Shield size={18} aria-hidden="true" /></span> Ruang Aspirasi</Link><SignOutButton /></div>{children}</main>
  </div>
}
