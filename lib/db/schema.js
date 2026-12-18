import { pgTable, text, boolean, timestamp, integer, bigint, varchar } from 'drizzle-orm/pg-core'

export const user = pgTable('user', {
  id: text('id').primaryKey(),
  name: text('name').notNull(),
  email: text('email').notNull().unique(),
  emailVerified: boolean('emailVerified').notNull().default(false),
  image: text('image'),
  role: text('role').notNull().default('mahasiswa'),
  nim: text('nim').unique(),
  noHp: text('noHp'),
  createdAt: timestamp('createdAt').notNull().defaultNow(),
  updatedAt: timestamp('updatedAt').notNull().defaultNow(),
})

export const session = pgTable('session', {
  id: text('id').primaryKey(),
  userId: text('userId').notNull(),
  token: text('token').notNull().unique(),
  expiresAt: timestamp('expiresAt').notNull(),
  ipAddress: text('ipAddress'),
  userAgent: text('userAgent'),
  createdAt: timestamp('createdAt').notNull().defaultNow(),
  updatedAt: timestamp('updatedAt').notNull().defaultNow(),
})

export const account = pgTable('account', {
  id: text('id').primaryKey(),
  accountId: text('accountId').notNull(),
  providerId: text('providerId').notNull(),
  userId: text('userId').notNull(),
  accessToken: text('accessToken'),
  refreshToken: text('refreshToken'),
  idToken: text('idToken'),
  accessTokenExpiresAt: timestamp('accessTokenExpiresAt'),
  refreshTokenExpiresAt: timestamp('refreshTokenExpiresAt'),
  scope: text('scope'),
  password: text('password'),
  createdAt: timestamp('createdAt').notNull().defaultNow(),
  updatedAt: timestamp('updatedAt').notNull().defaultNow(),
})

export const verification = pgTable('verification', {
  id: text('id').primaryKey(),
  identifier: text('identifier').notNull(),
  value: text('value').notNull(),
  expiresAt: timestamp('expiresAt').notNull(),
  createdAt: timestamp('createdAt').notNull().defaultNow(),
  updatedAt: timestamp('updatedAt').notNull().defaultNow(),
})

export const kategori = pgTable('kategori', {
  id: integer('id').primaryKey().generatedAlwaysAsIdentity(),
  nama: text('nama').notNull(),
  createdAt: timestamp('createdAt').notNull().defaultNow(),
})

export const laporan = pgTable('laporan', {
  id: bigint('id', { mode: 'number' }).primaryKey().generatedAlwaysAsIdentity(),
  userId: text('userId').notNull(),
  categoryId: integer('categoryId'),
  judul: varchar('judul', { length: 255 }).notNull(),
  isi: text('isi').notNull(),
  status: text('status').notNull().default('Menunggu'),
  anonim: boolean('anonim').notNull().default(false),
  privat: boolean('privat').notNull().default(false),
  createdAt: timestamp('createdAt').notNull().defaultNow(),
  updatedAt: timestamp('updatedAt').notNull().defaultNow(),
})

export const fotoLaporan = pgTable('foto_laporan', {
  id: bigint('id', { mode: 'number' }).primaryKey().generatedAlwaysAsIdentity(),
  reportId: bigint('reportId', { mode: 'number' }).notNull(),
  pathname: text('pathname').notNull(),
  contentType: text('contentType').notNull(),
  createdAt: timestamp('createdAt').notNull().defaultNow(),
})

export const tanggapan = pgTable('tanggapan', {
  id: bigint('id', { mode: 'number' }).primaryKey().generatedAlwaysAsIdentity(),
  reportId: bigint('reportId', { mode: 'number' }).notNull(),
  adminId: text('adminId').notNull(),
  isi: text('isi').notNull(),
  createdAt: timestamp('createdAt').notNull().defaultNow(),
})

export const arsip = pgTable('arsip', {
  id: bigint('id', { mode: 'number' }).primaryKey().generatedAlwaysAsIdentity(),
  reportId: bigint('reportId', { mode: 'number' }).notNull(),
  archivedBy: text('archivedBy').notNull(),
  keterangan: text('keterangan'),
  createdAt: timestamp('createdAt').notNull().defaultNow(),
})
