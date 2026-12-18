import './globals.css'
import { Geist, Geist_Mono } from 'next/font/google'

const geist = Geist({ subsets: ['latin'], variable: '--font-geist-sans' })
const geistMono = Geist_Mono({ subsets: ['latin'], variable: '--font-geist-mono' })

export const metadata = {
  title: 'Ruang Aspirasi | Pengaduan Mahasiswa',
  description: 'Sampaikan aspirasi, pantau tindak lanjut, dan bantu menciptakan kampus yang lebih baik.',
}

export const viewport = { themeColor: '#0b1525', width: 'device-width', initialScale: 1 }

export default function RootLayout({ children }) {
  return (
    <html lang="id" className="bg-background">
      <body className={`${geist.variable} ${geistMono.variable}`}>{children}</body>
    </html>
  )
}
