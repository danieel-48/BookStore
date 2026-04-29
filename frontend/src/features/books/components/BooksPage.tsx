import { Pencil, Trash2 } from 'lucide-react'
import { useAuth } from '../../../app/useAuth'
import { MessageModal } from '../../../shared/components/MessageModal'
import { Modal } from '../../../shared/components/Modal'
import { SectionHeader } from '../../../shared/components/SectionHeader'
import { formatCurrency } from '../../../shared/utils/format'
import { BookFormModal } from './BookFormModal'
import { useBooksPage } from '../hooks/useBooksPage'

export const BooksPage = () => {
  const { user } = useAuth()
  const {
    books,
    searchQuery,
    filteredBooksCount,
    currentPage,
    totalPages,
    isModalOpen,
    isUpdateConfirmOpen,
    isSuccessModalOpen,
    deleteTargetBookId,
    editingBookId,
    form,
    submitError,
    successMessage,
    openModal,
    openEditModal,
    closeModal,
    requestUpdateConfirmation,
    confirmUpdate,
    cancelUpdateConfirmation,
    requestDeleteConfirmation,
    confirmDelete,
    cancelDeleteConfirmation,
    closeSuccessModal,
    updateTextForm,
    updateNumberForm,
    setSearchQuery,
    setCurrentPage,
    submit,
  } = useBooksPage()
  const canDeleteBooks = user?.role === 'ADMIN'

  return (
    <div>
      <SectionHeader
        title="Inventory"
        description="Manage books, stock levels and pricing."
        actions={
          <button className="rounded-xl bg-slate-900 px-4 py-2 text-white" onClick={openModal}>
            New Book
          </button>
        }
      />

      <div className="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <label className="grid gap-1 text-sm text-slate-700">
          Search by ID or title
          <input
            className="rounded-xl border border-slate-200 px-4 py-2"
            value={searchQuery}
            onChange={(event) => setSearchQuery(event.target.value)}
            placeholder="Example: 12 or Don Quixote"
          />
        </label>
      </div>

      <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div className="hidden grid-cols-[1.7fr_1fr_1fr_120px_120px] gap-3 border-b border-slate-200 bg-slate-50 px-4 py-3 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500 md:grid">
          <span>Book</span>
          <span>Category</span>
          <span>Price</span>
          <span>Stock</span>
          <span>Actions</span>
        </div>
        <div className="divide-y divide-slate-200">
          {books.map((book) => (
            <article key={book.id} className="grid gap-4 px-4 py-4 md:grid-cols-[1.7fr_1fr_1fr_120px_120px] md:items-center md:gap-3">
              <div>
                <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Book</p>
                <p className="font-semibold text-slate-900">{book.title}</p>
                <p className="text-sm text-slate-500">{book.author}</p>
              </div>
              <div>
                <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Category</p>
                <span className="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs">{book.category}</span>
              </div>
              <div>
                <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Price</p>
                <p className="font-semibold text-slate-900">{formatCurrency(book.price)}</p>
              </div>
              <div>
                <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Stock</p>
                <p className="text-sm text-slate-600">{book.stock}</p>
              </div>
              <div>
                <p className="text-xs uppercase tracking-[0.18em] text-slate-400 md:hidden">Actions</p>
                <div className="flex gap-2">
                  <button
                    type="button"
                    aria-label="Edit book"
                    className="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-slate-700"
                    onClick={() => openEditModal(book)}
                  >
                    <Pencil className="h-4 w-4" />
                  </button>
                  {canDeleteBooks ? (
                    <button
                      type="button"
                      aria-label="Delete book"
                      className="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-rose-50 text-rose-700"
                      onClick={() => requestDeleteConfirmation(book.id)}
                    >
                      <Trash2 className="h-4 w-4" />
                    </button>
                  ) : null}
                </div>
              </div>
            </article>
          ))}
        </div>
      </div>

      <div className="mt-4 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <p>
          Showing {books.length} of {filteredBooksCount} books (page {currentPage} of {totalPages})
        </p>
        <div className="flex items-center gap-2">
          <button
            type="button"
            className="rounded-lg bg-slate-100 px-3 py-2 text-sm text-slate-700 disabled:cursor-not-allowed disabled:opacity-50"
            onClick={() => setCurrentPage((page) => Math.max(1, page - 1))}
            disabled={currentPage <= 1}
          >
            Previous
          </button>
          <button
            type="button"
            className="rounded-lg bg-slate-900 px-3 py-2 text-sm text-white disabled:cursor-not-allowed disabled:opacity-50"
            onClick={() => setCurrentPage((page) => Math.min(totalPages, page + 1))}
            disabled={currentPage >= totalPages}
          >
            Next
          </button>
        </div>
      </div>

      <BookFormModal
        title={editingBookId === null ? 'Create Book' : 'Update Book'}
        isOpen={isModalOpen}
        onClose={closeModal}
        form={form}
        onTextChange={updateTextForm}
        onNumberChange={updateNumberForm}
        onSubmit={editingBookId === null ? submit : requestUpdateConfirmation}
        submitError={submitError}
        submitLabel={editingBookId === null ? 'Save' : 'Update'}
      />

      <Modal title="Confirm Update" isOpen={isUpdateConfirmOpen} onClose={cancelUpdateConfirmation}>
        <div className="space-y-4">
          <p className="text-sm text-slate-600">Are you sure you want to update this book?</p>
          <div className="flex justify-end gap-2">
            <button className="rounded-lg bg-slate-100 px-3 py-2 text-sm text-slate-700" onClick={cancelUpdateConfirmation}>
              Cancel
            </button>
            <button className="rounded-lg bg-slate-900 px-3 py-2 text-sm text-white" onClick={() => void confirmUpdate()}>
              Confirm
            </button>
          </div>
        </div>
      </Modal>

      {canDeleteBooks ? (
        <Modal title="Confirm Delete" isOpen={deleteTargetBookId !== null} onClose={cancelDeleteConfirmation}>
          <div className="space-y-4">
            <p className="text-sm text-slate-600">Are you sure you want to delete this book?</p>
            <div className="flex justify-end gap-2">
              <button className="rounded-lg bg-slate-100 px-3 py-2 text-sm text-slate-700" onClick={cancelDeleteConfirmation}>
                Cancel
              </button>
              <button className="rounded-lg bg-rose-600 px-3 py-2 text-sm text-white" onClick={() => void confirmDelete()}>
                Delete
              </button>
            </div>
          </div>
        </Modal>
      ) : null}

      <MessageModal message={successMessage} isOpen={isSuccessModalOpen} onClose={closeSuccessModal} />
    </div>
  )
}
