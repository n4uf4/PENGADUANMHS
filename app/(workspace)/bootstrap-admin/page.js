import { redirect } from 'next/navigation'
import BootstrapForm from '../../../components/bootstrap-form'
import { requireUser } from '../../../lib/server-auth'

export default async function BootstrapAdminPage() {
  const user = await requireUser()
  if (user.role === 'admin') redirect('/admin')
  return <>
    <header className="page-heading"><div><div className="eyebrow">Pengaturan awal</div><h1>Siapkan pengelola</h1><p>Bootstrap hanya berhasil jika belum ada administrator terdaftar.</p></div></header>
    <BootstrapForm />
  </>
}
