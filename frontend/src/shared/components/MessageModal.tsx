import { Modal } from './Modal'

type MessageModalProps = {
  title?: string
  message: string
  isOpen: boolean
  onClose: () => void
  buttonLabel?: string
}

export const MessageModal = ({
  title = 'Success',
  message,
  isOpen,
  onClose,
  buttonLabel = 'Close',
}: MessageModalProps) => {
  return (
    <Modal title={title} isOpen={isOpen} onClose={onClose}>
      <div className="space-y-4">
        <p className="text-sm text-slate-600">{message}</p>
        <div className="flex justify-end">
          <button className="rounded-lg bg-slate-900 px-4 py-2 text-sm text-white" onClick={onClose}>
            {buttonLabel}
          </button>
        </div>
      </div>
    </Modal>
  )
}