import { BarChart3, Book, ClipboardList, Home, LogOut, ReceiptText, ShieldUser, Users } from 'lucide-react'
import { NavLink, Outlet } from 'react-router-dom'
import { useAuth } from '../../app/useAuth'

const navItems = [
  { to: '/', label: 'Dashboard', icon: Home },
  { to: '/sales', label: 'Sales POS', icon: ReceiptText },
  { to: '/books', label: 'Inventory', icon: Book },
  { to: '/clients', label: 'Clients', icon: Users },
  { to: '/users', label: 'Users', icon: ShieldUser },
  { to: '/reports', label: 'Reports', icon: BarChart3 },
]

export const SidebarLayout = () => {
  const { user, logout } = useAuth()

  return (
    <div className="min-h-screen bg-slate-100">
      <div className="mx-auto flex max-w-[1600px] gap-6 p-4 lg:p-6">
        <aside className="hidden w-72 shrink-0 rounded-3xl bg-slate-950 p-6 text-slate-100 shadow-2xl lg:block">
          <div className="mb-8 flex items-center gap-3">
            <ClipboardList className="h-8 w-8 text-amber-300" />
            <div>
              <p className="text-lg font-semibold">BookStore</p>
              <p className="text-xs uppercase tracking-[0.2em] text-slate-400">Control center</p>
            </div>
          </div>

          <nav className="space-y-2">
            {navItems.map((item) => {
              const Icon = item.icon
              return (
                <NavLink
                  key={item.to}
                  to={item.to}
                  className={({ isActive }) =>
                    `flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition ${
                      isActive ? 'bg-amber-300 text-slate-900' : 'text-slate-300 hover:bg-slate-800'
                    }`
                  }
                >
                  <Icon className="h-4 w-4" />
                  {item.label}
                </NavLink>
              )
            })}
          </nav>

          <div className="mt-8 rounded-xl border border-slate-700 p-4 text-xs">
            <p className="font-semibold text-slate-200">{user?.name}</p>
            <p className="mt-1 text-slate-400">{user?.role}</p>
            <button
              onClick={() => logout()}
              className="mt-4 flex w-full items-center justify-center gap-2 rounded-lg bg-slate-800 px-3 py-2 text-slate-100 hover:bg-slate-700"
            >
              <LogOut className="h-4 w-4" />
              Logout
            </button>
          </div>
        </aside>

        <main className="w-full rounded-3xl bg-white p-4 shadow-xl lg:p-6">
          <Outlet />
        </main>
      </div>
    </div>
  )
}
