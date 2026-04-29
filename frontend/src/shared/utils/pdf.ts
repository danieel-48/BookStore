import jsPDF from 'jspdf'
import type { Sale } from '../../features/sales/types/sale'
import { formatCurrency, formatDateTime } from './format'
import { getSaleNumber } from './sale'

export const exportSaleBillPdf = (sale: Sale) => {
  const doc = new jsPDF()
  const pageWidth = doc.internal.pageSize.getWidth()
  const saleNumber = getSaleNumber(sale)
  const left = 14
  const right = pageWidth - 14

  doc.setFillColor(15, 23, 42)
  doc.rect(0, 0, pageWidth, 34, 'F')
  doc.setTextColor(255, 255, 255)
  doc.setFontSize(20)
  doc.text('BOOKSTORE', left, 16)
  doc.setFontSize(10)
  doc.text('Sales bill / customer receipt', left, 24)

  doc.setTextColor(15, 23, 42)
  doc.setDrawColor(203, 213, 225)
  doc.setLineWidth(0.3)

  doc.setFontSize(10)
  doc.roundedRect(left, 42, 86, 34, 3, 3)
  doc.text('BILL TO', left + 4, 49)
  doc.setFontSize(12)
  doc.text(sale.client.name, left + 4, 57)
  doc.setFontSize(10)
  doc.text(`Client ID: ${sale.client.id}`, left + 4, 64)
  if (sale.client.email) {
    doc.text(`Email: ${sale.client.email}`, left + 4, 71)
  }

  doc.roundedRect(right - 72, 42, 72, 46, 3, 3)
  doc.text('BILL DETAILS', right - 68, 49)
  doc.text(`Sale No: ${saleNumber}`, right - 68, 57)
  doc.text(`Date: ${formatDateTime(sale.sold_at)}`, right - 68, 71)
  doc.text(`Seller: ${sale.user.name}`, right - 68, 78)

  let y = 100
  doc.setFillColor(241, 245, 249)
  doc.rect(left, y, right - left, 10, 'F')
  doc.setFontSize(10)
  doc.text('Book', left + 3, y + 6.5)
  doc.text('Qty', left + 108, y + 6.5)
  doc.text('Unit Price', left + 128, y + 6.5)
  doc.text('Amount', left + 165, y + 6.5)
  y += 14

  sale.items.forEach((item) => {
    const titleLines = doc.splitTextToSize(item.book.title, 96)
    const rowHeight = Math.max(10, titleLines.length * 5 + 3)

    doc.text(titleLines, left + 3, y)
    doc.text(String(item.quantity), left + 111, y)
    doc.text(formatCurrency(item.unit_price), left + 128, y)
    doc.text(formatCurrency(item.line_total), left + 165, y)
    doc.line(left, y + rowHeight - 4, right, y + rowHeight - 4)

    y += rowHeight
  })

  y += 4
  const summaryX = right - 72
  doc.setFontSize(11)
  doc.text('Subtotal:', summaryX, y)
  doc.text(formatCurrency(sale.total), right, y, { align: 'right' })
  y += 8
  doc.setFont('helvetica', 'bold')
  doc.text('Total:', summaryX, y)
  doc.text(formatCurrency(sale.total), right, y, { align: 'right' })
  doc.setFont('helvetica', 'normal')

  y += 14
  doc.setFontSize(10)
  doc.text('Thank you for your purchase.', left, y)
  doc.text('Please keep this bill for your records.', left, y + 6)

  doc.save(`sale-${saleNumber}.pdf`)
}
