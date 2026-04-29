import { BookOpenText } from 'lucide-react'
import { useLoginForm } from '../hooks/useLoginForm'

export const LoginPage = () => {
  const { email, password, error, isSubmitting, setEmail, setPassword, submit } = useLoginForm()

  return (
    <div className="min-h-screen bg-[radial-gradient(circle_at_top_left,_#fdf2f8,_#f8fafc_30%,_#e2e8f0)] p-6">
      <div className="mx-auto grid min-h-[calc(100vh-3rem)] max-w-5xl items-center gap-8 lg:grid-cols-2">
        <div className="rounded-3xl border border-slate-200 bg-white/80 p-10 shadow-xl backdrop-blur">
          <p className="text-sm uppercase tracking-[0.22em] text-slate-500">BookStore Platform</p>
          <h1 className="mt-4 text-4xl font-semibold text-slate-900">Sell smarter, manage faster</h1>
          <p className="mt-4 text-slate-600">
            Secure POS workflows, inventory visibility, and role-driven management in one dashboard.
          </p>
        </div>

        <form onSubmit={submit} className="rounded-3xl bg-slate-950 p-10 text-slate-100 shadow-2xl">
          <div className="mb-8 flex items-center gap-3">
            <BookOpenText className="h-7 w-7 text-rose-300" />
            <h2 className="text-2xl font-semibold">Sign In</h2>
          </div>

          <label className="mb-4 block text-sm">
            Email
            <input
              className="mt-2 w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-3 outline-none ring-0 focus:border-rose-300"
              value={email}
              onChange={(event) => setEmail(event.target.value)}
            />
          </label>

          <label className="mb-4 block text-sm">
            Password
            <input
              type="password"
              className="mt-2 w-full rounded-xl border border-slate-700 bg-slate-900 px-4 py-3 outline-none ring-0 focus:border-rose-300"
              value={password}
              onChange={(event) => setPassword(event.target.value)}
            />
          </label>

          {error ? <p className="mb-4 rounded-xl bg-rose-300/20 p-3 text-sm text-rose-200">{error}</p> : null}

          <button
            type="submit"
            disabled={isSubmitting}
            className="w-full rounded-xl bg-rose-300 px-4 py-3 font-semibold text-slate-900 transition hover:bg-rose-200 disabled:opacity-70"
          >
            {isSubmitting ? 'Signing in...' : 'Enter Dashboard'}
          </button>
        </form>
      </div>
    </div>
  )
}
