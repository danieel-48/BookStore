import { Pencil, Trash2 } from 'lucide-react'
import { useAuth } from '../../../app/useAuth'
import { MessageModal } from '../../../shared/components/MessageModal'
import { Modal } from '../../../shared/components/Modal'
import { SectionHeader } from '../../../shared/components/SectionHeader'
import { ClientFormModal } from './ClientFormModal'
import { useClientsPage } from '../hooks/useClientsPage'

export const ClientsPage = () => {
  const { user } = useAuth()
  const {
    clients,
    clientsCount,
    currentPage,
    totalPages,
    pageNumbers,
    isModalOpen,
    isUpdateConfirmOpen,
    isSuccessModalOpen,
    deleteTargetClientId,
    editingClientId,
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
    updateForm,
    setCurrentPage,
    submit,
  } = useClientsPage()
  const canDeleteClients = user?.role === 'ADMIN'

  return (
    <div>
      <SectionHeader
        title="Clients"
        description="Customer records for faster checkout and reports."
        actions={
          <button className="rounded-xl bg-slate-900 px-4 py-2 text-white" onClick={openModal}>
            New Client
          </button>
        }
      />

      <div className="overflow-hidden rounded-2xl border border-slate-200">
        <table className="w-full text-left text-sm">
          <thead className="bg-slate-50 text-slate-600">
            <tr>
              <th className="px-4 py-3">Name</th>
              <th className="px-4 py-3">Email</th>
              <th className="px-4 py-3">Phone</th>
              <th className="px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody>
            {clients.map((client) => (
              <tr key={client.id} className="border-t border-slate-200">
                <td className="px-4 py-3 font-medium text-slate-900">{client.name}</td>
                <td className="px-4 py-3">{client.email}</td>
                <td className="px-4 py-3">{client.phone}</td>
                <td className="px-4 py-3">
                  <div className="flex gap-2">
                    <button
                      type="button"
                      aria-label="Edit client"
                      className="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-700"
                      onClick={() => openEditModal(client)}
                    >
                      <Pencil className="h-4 w-4" />
                    </button>
                    {canDeleteClients ? (
                      <button
                        type="button"
                        aria-label="Delete client"
                        className="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-rose-50 text-rose-700"
                        onClick={() => requestDeleteConfirmation(client.id)}
                      >
                        <Trash2 className="h-4 w-4" />
                      </button>
                    ) : null}
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {totalPages > 1 ? (
        <div className="mt-4 flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 shadow-sm sm:flex-row sm:items-center sm:justify-between">
          <p>
            Showing {clients.length} clients on page {currentPage} of {totalPages} ({clientsCount} total)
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

      <ClientFormModal
        title={editingClientId === null ? 'Create Client' : 'Update Client'}
        isOpen={isModalOpen}
        onClose={closeModal}
        form={form}
        onFieldChange={updateForm}
        onSubmit={editingClientId === null ? submit : requestUpdateConfirmation}
        submitError={submitError}
        submitLabel={editingClientId === null ? 'Save' : 'Update'}
      />

      <Modal title="Confirm Update" isOpen={isUpdateConfirmOpen} onClose={cancelUpdateConfirmation}>
        <div className="space-y-4">
          <p className="text-sm text-slate-600">Are you sure you want to update this client?</p>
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

      {canDeleteClients ? (
        <Modal title="Confirm Delete" isOpen={deleteTargetClientId !== null} onClose={cancelDeleteConfirmation}>
          <div className="space-y-4">
            <p className="text-sm text-slate-600">Are you sure you want to delete this client?</p>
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
