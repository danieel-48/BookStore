import { Eye, FileDown } from 'lucide-react'
import { Modal } from '../../../shared/components/Modal'
import { SectionHeader } from '../../../shared/components/SectionHeader'
import { formatCurrency, formatDateTime } from '../../../shared/utils/format'
import { getSaleNumber } from '../../../shared/utils/sale'
import { useReportsPage } from '../hooks/useReportsPage'

export const ReportsPage = () => {
  const {
    tabs,
    filters,
    setFilters,
    result,
    paginatedSales,
    currentPage,
    totalPages,
    pageNumbers,
    setCurrentPage,
    isLoading,
    error,
    clientsError,
    booksError,
    usersError,
    currentUser,
    clients,
    books,
    users,
    selectedSale,
    setSelectedSale,
    totalAmount,
    exportPdf,
    exportSaleBill,
  } = useReportsPage()

  return (
    <div>
      <SectionHeader
        title="Reports"
        description="Daily, monthly and yearly sales with filtering and export."
        actions={
          <button className="rounded-xl bg-slate-900 px-4 py-2 text-white" onClick={exportPdf}>
            Export to PDF
          </button>
        }
      />

      <div className="mb-4 flex flex-wrap gap-2">
        {tabs.map((tab) => (
          <button
            key={tab}
            className={`rounded-xl px-4 py-2 text-sm font-medium ${
              filters.period === tab ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700'
            }`}
            onClick={() => setFilters((current) => ({ ...current, period: tab }))}
          >
            {tab}
          </button>
        ))}
      </div>

      <div className={`mb-5 grid gap-3 md:grid-cols-2 ${currentUser?.role === 'ADMIN' ? 'xl:grid-cols-4' : 'xl:grid-cols-3'}`}>
        <label className="min-w-0 grid gap-1 text-sm text-slate-700">
          Date
          <input
            type="date"
            className="rounded-xl border border-slate-200 px-3 py-2"
            value={filters.date ?? ''}
            onChange={(event) => setFilters((current) => ({ ...current, date: event.target.value }))}
          />
        </label>

        <label className="min-w-0 grid gap-1 text-sm text-slate-700">
          Client
          <select
            className="w-full min-w-0 rounded-xl border border-slate-200 px-3 py-2"
            value={filters.client_id ?? ''}
            onChange={(event) => setFilters((current) => ({ ...current, client_id: event.target.value }))}
          >
            <option value="">All clients</option>
            {clients.map((client) => (
              <option key={client.id} value={client.id}>
                {client.name}
              </option>
            ))}
          </select>
        </label>

        <label className="min-w-0 grid gap-1 text-sm text-slate-700">
          Book
          <select
            className="w-full min-w-0 rounded-xl border border-slate-200 px-3 py-2"
            value={filters.book_id ?? ''}
            onChange={(event) => setFilters((current) => ({ ...current, book_id: event.target.value }))}
          >
            <option value="">All books</option>
            {books.map((book) => (
              <option key={book.id} value={book.id}>
                {book.title}
              </option>
            ))}
          </select>
        </label>

        {currentUser?.role === 'ADMIN' ? (
          <label className="min-w-0 grid gap-1 text-sm text-slate-700">
            User
            <select
              className="w-full min-w-0 rounded-xl border border-slate-200 px-3 py-2"
              value={filters.user_id ?? ''}
              onChange={(event) => setFilters((current) => ({ ...current, user_id: event.target.value }))}
            >
              <option value="">All users</option>
              {users.map((item) => (
                <option key={item.id} value={item.id}>
                  {item.name}
                </option>
              ))}
            </select>
          </label>
        ) : null}
      </div>

      {error ? <p className="mb-5 rounded-xl bg-rose-50 p-3 text-sm text-rose-700">{error}</p> : null}
      {clientsError ? <p className="mb-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-700">{clientsError}</p> : null}
      {booksError ? <p className="mb-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-700">{booksError}</p> : null}
      {currentUser?.role === 'ADMIN' && usersError ? (
        <p className="mb-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-700">{usersError}</p>
      ) : null}

      <section className="space-y-5">
        <div className="flex items-center justify-between">
          <div>
            <h2 className="text-lg font-semibold text-slate-900">Sales Report</h2>
            <p className="text-sm text-slate-500">Browse generated sales and export matching bills.</p>
          </div>
        </div>

        {isLoading ? <p className="rounded-2xl border border-slate-200 bg-slate-50 p-4 text-slate-600">Loading report...</p> : null}

        {!isLoading && result.sales.length === 0 ? (
          <p className="rounded-2xl border border-slate-200 bg-slate-50 p-6 text-center text-slate-500">
            No sales found for the selected filters.
          </p>
        ) : null}

        <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
          <div className="hidden grid-cols-[100px_1.3fr_1fr_120px_180px] gap-3 border-b border-slate-200 bg-slate-50 px-4 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500 md:grid">
            <span>Sale</span>
            <span>Date</span>
            <span>Client</span>
            <span>Total</span>
            <span>Actions</span>
          </div>

          <div className="divide-y divide-slate-200">
            {paginatedSales.map((sale) => (
              <article key={sale.id} className="grid gap-4 px-4 py-4 md:grid-cols-[100px_1.3fr_1fr_120px_180px] md:items-start md:gap-3">
                <div>
                  <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Sale</p>
                  <p className="font-semibold text-slate-900">#{sale.id}</p>
                </div>

                <div>
                  <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Date</p>
                  <p className="text-sm text-slate-700">{formatDateTime(sale.sold_at)}</p>
                  <p className="text-xs text-slate-500">User: {sale.user.name}</p>
                </div>

                <div>
                  <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Client</p>
                  <p className="text-sm font-medium text-slate-900">{sale.client.name}</p>
                  <p className="text-xs text-slate-500">{sale.client.email || 'No email'}</p>
                </div>

                <div>
                  <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Total</p>
                  <span className="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                    {formatCurrency(sale.total)}
                  </span>
                </div>

                <div>
                  <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Actions</p>
                  <div className="flex flex-wrap gap-2">
                    <button
                      aria-label="View sale detail"
                      className="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-700"
                      onClick={() => setSelectedSale(sale)}
                    >
                      <Eye className="h-4 w-4" />
                    </button>
                    <button
                      aria-label="Export bill"
                      className="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-slate-900 text-white"
                      onClick={() => exportSaleBill(sale)}
                    >
                      <FileDown className="h-4 w-4" />
                    </button>
                  </div>
                </div>
              </article>
            ))}
          </div>
        </div>

        {!isLoading && result.sales.length > 0 && totalPages > 1 ? (
          <div className="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <p>
              Showing {paginatedSales.length} sales on page {currentPage} of {totalPages} ({result.sales.length} total)
            </p>
            <div className="flex items-center gap-2">
              <button
                type="button"
                className="rounded-lg bg-slate-100 px-3 py-2 text-slate-700 disabled:cursor-not-allowed disabled:opacity-50"
                onClick={() => setCurrentPage((page) => Math.max(1, page - 1))}
                disabled={currentPage <= 1}
              >
                Previous
              </button>
              {pageNumbers.map((page) => (
                <button
                  key={page}
                  type="button"
                  className={`h-9 min-w-9 rounded-lg px-3 text-sm ${
                    currentPage === page ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-700'
                  }`}
                  onClick={() => setCurrentPage(page)}
                >
                  {page}
                </button>
              ))}
              <button
                type="button"
                className="rounded-lg bg-slate-900 px-3 py-2 text-white disabled:cursor-not-allowed disabled:opacity-50"
                onClick={() => setCurrentPage((page) => Math.min(totalPages, page + 1))}
                disabled={currentPage >= totalPages}
              >
                Next
              </button>
            </div>
          </div>
        ) : null}
      </section>

      <section className="mt-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <div className="flex items-center justify-between gap-3 border-b border-slate-200 pb-3">
          <div>
            <h2 className="text-lg font-semibold text-slate-900">Summary</h2>
            <p className="text-sm text-slate-500">Sales totals grouped by the selected period.</p>
          </div>
          <p className="text-sm font-semibold text-slate-900">Grand total: {formatCurrency(totalAmount)}</p>
        </div>

        <div className="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
          {!isLoading && result.summary.length === 0 ? (
            <p className="rounded-xl bg-slate-50 p-3 text-sm text-slate-600">No summary data for the selected filters.</p>
          ) : null}
          {result.summary.map((row) => (
            <div key={row.period} className="rounded-xl bg-slate-50 p-3">
              <p className="font-medium text-slate-900">{row.period}</p>
              <p className="mt-1 text-sm text-slate-600">Sales: {row.sales_count}</p>
              <p className="text-sm text-slate-600">Total: {formatCurrency(Number(row.total_amount))}</p>
            </div>
          ))}
        </div>
      </section>

      <Modal title="Sale Detail" size="lg" isOpen={Boolean(selectedSale)} onClose={() => setSelectedSale(null)}>
        {selectedSale ? (
          <div>
            <p className="text-sm text-slate-600">Sale #{selectedSale.id}</p>
            <p className="text-sm text-slate-600">Sale number: {getSaleNumber(selectedSale)}</p>
            <p className="text-sm text-slate-600">Date: {formatDateTime(selectedSale.sold_at)}</p>
            <div className="mt-4 overflow-hidden rounded-xl border border-slate-200">
              <table className="w-full text-sm">
                <thead className="bg-slate-50">
                  <tr>
                    <th className="px-3 py-2 text-left">Book</th>
                    <th className="px-3 py-2 text-left">Qty</th>
                    <th className="px-3 py-2 text-left">Total</th>
                  </tr>
                </thead>
                <tbody>
                  {selectedSale.items.map((item) => (
                    <tr key={item.id} className="border-t border-slate-200">
                      <td className="px-3 py-2">{item.book.title}</td>
                      <td className="px-3 py-2">{item.quantity}</td>
                      <td className="px-3 py-2">{formatCurrency(item.line_total)}</td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        ) : null}
      </Modal>
    </div>
  )
}
