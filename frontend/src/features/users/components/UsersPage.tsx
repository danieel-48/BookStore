import { Modal } from '../../../shared/components/Modal'
import { SectionHeader } from '../../../shared/components/SectionHeader'
import { useUsersPage } from '../hooks/useUsersPage'

export const UsersPage = () => {
  const { currentUser, users, isModalOpen, form, submitError, openModal, closeModal, updateForm, submit, removeUser } =
    useUsersPage()

  if (currentUser?.role !== 'ADMIN') {
    return <p className="rounded-2xl bg-amber-50 p-4 text-amber-700">Only ADMIN users can manage system users.</p>
  }

  return (
    <div>
      <SectionHeader
        title="Users"
        description="Manage staff access and roles."
        actions={
          <button className="rounded-xl bg-slate-900 px-4 py-2 text-white" onClick={openModal}>
            New User
          </button>
        }
      />

      <div className="grid gap-4 md:grid-cols-2">
        {users.map((item) => (
          <article key={item.id} className="rounded-2xl border border-slate-200 p-4 shadow-sm">
            <h2 className="font-semibold text-slate-900">{item.name}</h2>
            <p className="text-sm text-slate-500">{item.email}</p>
            <p className="mt-2 inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs">{item.role}</p>
            <button className="mt-4 rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700" onClick={() => removeUser(item.id)}>
              Delete
            </button>
          </article>
        ))}
      </div>

      <Modal title="Create User" isOpen={isModalOpen} onClose={closeModal}>
        <form className="grid gap-3" onSubmit={submit}>
          <label className="grid gap-1 text-sm text-slate-700">
            Name
            <input
              className="rounded-xl border border-slate-200 px-4 py-2"
              value={form.name}
              onChange={(event) => updateForm('name', event.target.value)}
            />
          </label>
          <label className="grid gap-1 text-sm text-slate-700">
            Email
            <input
              className="rounded-xl border border-slate-200 px-4 py-2"
              value={form.email}
              onChange={(event) => updateForm('email', event.target.value)}
            />
          </label>
          <label className="grid gap-1 text-sm text-slate-700">
            Password
            <input
              className="rounded-xl border border-slate-200 px-4 py-2"
              type="password"
              value={form.password ?? ''}
              onChange={(event) => updateForm('password', event.target.value)}
            />
          </label>
          <label className="grid gap-1 text-sm text-slate-700">
            Role
            <select
              className="rounded-xl border border-slate-200 px-4 py-2"
              value={form.role}
              onChange={(event) => updateForm('role', event.target.value)}
            >
              <option value="EMPLOYEE">EMPLOYEE</option>
              <option value="ADMIN">ADMIN</option>
            </select>
          </label>
          {submitError ? <p className="text-sm text-rose-600">{submitError}</p> : null}
          <button className="rounded-xl bg-slate-900 px-4 py-2 text-white">Save</button>
        </form>
      </Modal>
    </div>
  )
}
