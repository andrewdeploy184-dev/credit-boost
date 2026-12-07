import { CheckCircle, XCircle, Smartphone, Loader2 } from 'lucide-react';
import { formatCurrencyShort } from '@/utils/format';
import type { PaymentStatus as PaymentStatusType } from '@/types';

interface PaymentStatusProps {
  state:
    | { type: 'processing'; transactionId: string }
    | { type: 'success'; status: PaymentStatusType }
    | { type: 'failed'; message: string }
    | { type: 'cancelled' };
  onRetry?: () => void;
  onClose?: () => void;
}

export function PaymentStatusView({ state, onRetry, onClose }: PaymentStatusProps) {
  if (state.type === 'processing') {
    return (
      <div className="fixed inset-0 z-50 bg-white flex flex-col items-center justify-center p-6 animate-fade-in">
        <div className="max-w-sm w-full text-center">
          <div className="w-20 h-20 mx-auto mb-6 rounded-full bg-brand-100 flex items-center justify-center">
            <Smartphone className="w-10 h-10 text-brand-600 animate-pulse" />
          </div>
          <h2 className="text-xl font-bold text-charcoal-900 mb-2">STK Push sent!</h2>
          <p className="text-charcoal-600 mb-6">Check your phone and enter your M-Pesa PIN to complete the payment.</p>
          <div className="flex items-center justify-center gap-2 text-sm text-charcoal-500">
            <Loader2 className="w-4 h-4 animate-spin" />
            <span>Waiting for confirmation...</span>
          </div>
        </div>
      </div>
    );
  }

  if (state.type === 'success') {
    const { status } = state;
    return (
      <div className="fixed inset-0 z-50 bg-white flex flex-col items-center justify-center p-6 animate-fade-in overflow-y-auto">
        <div className="max-w-sm w-full text-center">
          <div className="w-20 h-20 mx-auto mb-6 rounded-full bg-brand-100 flex items-center justify-center">
            <CheckCircle className="w-10 h-10 text-brand-600" />
          </div>
          <h2 className="text-xl font-bold text-charcoal-900 mb-2">Payment successful!</h2>
          <p className="text-charcoal-600 mb-6">Your request has been received and is being processed.</p>
          <div className="bg-charcoal-50 rounded-2xl p-4 text-left space-y-3 mb-6">
            <div className="flex justify-between">
              <span className="text-sm text-charcoal-500">Limit boosted to</span>
              <span className="text-sm font-semibold text-charcoal-900">{formatCurrencyShort(status.limit_amount)}</span>
            </div>
            <div className="flex justify-between">
              <span className="text-sm text-charcoal-500">Amount paid</span>
              <span className="text-sm font-semibold text-charcoal-900">{formatCurrencyShort(status.fee_amount)}</span>
            </div>
            {status.mpesa_receipt_number && (
              <div className="flex justify-between">
                <span className="text-sm text-charcoal-500">M-Pesa receipt</span>
                <span className="text-sm font-semibold text-charcoal-900 font-mono">{status.mpesa_receipt_number}</span>
              </div>
            )}
            <div className="flex justify-between">
              <span className="text-sm text-charcoal-500">Reference</span>
              <span className="text-sm font-semibold text-charcoal-900 font-mono text-xs">{status.transaction_reference}</span>
            </div>
          </div>
          <button onClick={onClose} className="btn-primary w-full py-3.5">Done</button>
        </div>
      </div>
    );
  }

  if (state.type === 'failed' || state.type === 'cancelled') {
    const message = state.type === 'failed' ? state.message : 'Payment was cancelled';
    return (
      <div className="fixed inset-0 z-50 bg-white flex flex-col items-center justify-center p-6 animate-fade-in">
        <div className="max-w-sm w-full text-center">
          <div className="w-20 h-20 mx-auto mb-6 rounded-full bg-red-100 flex items-center justify-center">
            <XCircle className="w-10 h-10 text-red-600" />
          </div>
          <h2 className="text-xl font-bold text-charcoal-900 mb-2">
            {state.type === 'cancelled' ? 'Payment cancelled' : 'Payment unsuccessful'}
          </h2>
          <p className="text-charcoal-600 mb-6">{message}</p>
          <div className="flex gap-3">
            <button onClick={onClose} className="btn-secondary flex-1 py-3.5">Cancel</button>
            {onRetry && <button onClick={onRetry} className="btn-primary flex-1 py-3.5">Try again</button>}
          </div>
        </div>
      </div>
    );
  }

  return null;
}
