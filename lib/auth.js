import { betterAuth } from 'better-auth'
import { nextCookies } from 'better-auth/next-js'
import { pool } from './db/index.js'

const runtimeOrigins = ['V0_RUNTIME_URL', 'V0_DEV_APP_URL', 'V0_BUILD_URL', 'V0_SANDBOX_URL']
const trustedOrigins = [
  ...(process.env.NODE_ENV === 'development'
    ? ['http://localhost:3000', ...runtimeOrigins.map((key) => process.env[key]).filter(Boolean)]
    : []),
  ...(process.env.NODE_ENV === 'production'
    ? [process.env.VERCEL_URL, process.env.VERCEL_PROJECT_PRODUCTION_URL]
        .filter(Boolean)
        .map((url) => `https://${url}`)
    : []),
  ...(process.env.BETTER_AUTH_TRUSTED_ORIGINS || '').split(',').map((origin) => origin.trim()).filter(Boolean),
]

export const auth = betterAuth({
  database: pool,
  baseURL:
    process.env.BETTER_AUTH_URL ||
    (process.env.VERCEL_PROJECT_PRODUCTION_URL
      ? `https://${process.env.VERCEL_PROJECT_PRODUCTION_URL}`
      : process.env.VERCEL_URL
        ? `https://${process.env.VERCEL_URL}`
        : process.env.V0_RUNTIME_URL),
  emailAndPassword: { enabled: true, autoSignIn: true },
  user: {
    additionalFields: {
      nim: { type: 'string', required: true, input: true },
      noHp: { type: 'string', required: false, input: true },
      role: { type: 'string', required: false, defaultValue: 'mahasiswa', input: false },
    },
  },
  trustedOrigins,
  session: { expiresIn: 60 * 60 * 24 * 7, updateAge: 60 * 60 * 24 },
  plugins: [nextCookies()],
  ...(process.env.NODE_ENV === 'development'
    ? { advanced: { defaultCookieAttributes: { sameSite: 'none', secure: true } } }
    : {}),
})
