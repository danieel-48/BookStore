import { BookOpen, DollarSign, Receipt, UsersRound } from 'lucide-react'
import { useNavigate } from 'react-router-dom'
import { SectionHeader } from '../../../shared/components/SectionHeader'
import { formatCurrency } from '../../../shared/utils/format'
import { useDashboard } from '../hooks/useDashboard'

export const DashboardPage = () => {
  const { stats } = useDashboard()
  const navigate = useNavigate()

  const cards = [
    { label: 'Books in Inventory', value: stats.totalBooks, icon: BookOpen, color: 'from-amber-100 to-amber-50', to: '/books' },
    { label: 'Registered Clients', value: stats.totalClients, icon: UsersRound, color: 'from-sky-100 to-sky-50', to: '/clients' },
    {
      label: 'Sales Today',
      value: formatCurrency(stats.salesToday),
      icon: DollarSign,
      color: 'from-emerald-100 to-emerald-50',
      to: '/sales',
    },
    { label: 'Transactions Today', value: stats.transactionsToday, icon: Receipt, color: 'from-rose-100 to-rose-50', to: '/reports' },
  ]

  return (
    <div>
      <SectionHeader
        title="Dashboard"
        description="Overview of inventory, clients and sales performance for today."
      />

      <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        {cards.map((card) => {
          const Icon = card.icon
          return (
            <button
              key={card.label}
              type="button"
              onClick={() => navigate(card.to)}
              className={`rounded-2xl bg-gradient-to-br ${card.color} p-5 text-left shadow-sm transition hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400`}
            >
              <div className="mb-10 flex items-center justify-between">
                <p className="text-sm text-slate-600">{card.label}</p>
                <Icon className="h-5 w-5 text-slate-700" />
              </div>
              <p className="text-3xl font-semibold text-slate-900">{card.value}</p>
            </button>
          )
        })}
      </div>
    </div>
  )
}
