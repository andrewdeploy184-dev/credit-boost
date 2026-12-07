import { useState } from 'react';
import { X, Shield, Phone, User } from 'lucide-react';
import { clsx } from 'clsx';
import { formatCurrencyShort, validateKenyanId, validateKenyanPhone } from '@/utils/format';
import type { LimitOption } from '@/types';

interface PaymentModalProps {
  open: boolean;
  limitOption: LimitOption | null;
  onClose: () => void;
  onSubmit: (data: { idNumber: string; phoneNumber: string }) => void;
  submitting: boolean;
}

export function PaymentModal({ open, limitOption, onClose, onSubmit, submitting }: PaymentModalProps) {
  const [idNumber, setIdNumber] = useState('');
  const [phoneNumber, setPhoneNumber] = useState('');
  const [errors, setErrors] = useState<{ idNumber?: string; phoneNumber?: string }>({});
  const [touched, setTouched] = useState<{ idNumber?: boolean; phoneNumber?: boolean }>({});

  if (!open || !limitOption) return null;

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    const newErrors: { idNumber?: string; phoneNumber?: string } = {};
    const idErr = validateKenyanId(idNumber);
    const phoneErr = validateKenyanPhone(phoneNumber);
    if (idErr) newErrors.idNumber = idErr;
    if (phoneErr) newErrors.phoneNumber = phoneErr;
    setErrors(newErrors);
    setTouched({ idNumber: true, phoneNumber: true });

    if (Object.keys(newErrors).length === 0) {
      onSubmit({ idNumber: idNumber.trim(), phoneNumber: phoneNumber.trim() });
    }
  };

  return (
    <div className="fixed inset-0 z-50 flex items-end sm:items-center justify-center" role="dialog" aria-modal="true">
      <div className="absolute inset-0 bg-black/50 backdrop-blur-sm animate-fade-in" onClick={onClose} />
      <div className="relative w-full max-w-lg bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl animate-slide-up max-h-[92vh] overflow-y-auto">
        <div className="bg-brand-600 text-white p-6 rounded-t-3xl">
          <button onClick={onClose} className="absolute top-4 right-4 p-2 hover:bg-white/20 rounded-full" aria-label="Close">
            <X className="w-5 h-5" />
          </button>
          <h2 className="text-xl font-bold mb-1">Complete Your Request</h2>
          <p className="text-sm text-white/90">Enter your details to boost your limit</p>
        </div>

        <div className="grid grid-cols-2 gap-px bg-charcoal-200 border-b border-charcoal-200">
          <div className="bg-white p-4 text-center">
            <p className="text-xs text-charcoal-500 mb-1">New limit</p>
            <p className="text-lg font-bold text-charcoal-900">{formatCurrencyShort(limitOption.limit_amount)}</p>
          </div>
          <div className="bg-white p-4 text-center">
            <p className="text-xs text-charcoal-500 mb-1">Processing fee</p>
            <p className="text-lg font-bold text-charcoal-900">{formatCurrencyShort(limitOption.fee_amount)}</p>
          </div>
        </div>

        <form onSubmit={handleSubmit} className="p-6 space-y-5">
          <div>
            <label htmlFor="idNumber" className="block text-sm font-semibold text-charcoal-800 mb-2">ID Number</label>
            <div className="relative">
              <User className="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-charcoal-400" />
              <input
                id="idNumber"
                type="text"
                inputMode="numeric"
                placeholder="e.g. 12345678"
                value={idNumber}
                onChange={(e) => setIdNumber(e.target.value.replace(/\D/g, '').slice(0, 8))}
                className={clsx('input-field pl-11', errors.idNumber && touched.idNumber && 'input-field-error')}
              />
            </div>
            {errors.idNumber && touched.idNumber && <p className="mt-1.5 text-xs text-red-600">{errors.idNumber}</p>}
          </div>

          <div>
            <label htmlFor="phoneNumber" className="block text-sm font-semibold text-charcoal-800 mb-2">M-Pesa Phone Number</label>
            <div className="relative">
              <Phone className="absolute left-3.5 top-1/2 -translate-y-1/2 w-5 h-5 text-charcoal-400" />
              <input
                id="phoneNumber"
                type="tel"
                placeholder="0712 345 678"
                value={phoneNumber}
                onChange={(e) => setPhoneNumber(e.target.value)}
                className={clsx('input-field pl-11', errors.phoneNumber && touched.phoneNumber && 'input-field-error')}
              />
            </div>
            <p className="mt-1.5 text-xs text-charcoal-500">You will receive an M-Pesa STK push on this number</p>
            {errors.phoneNumber && touched.phoneNumber && <p className="mt-1 text-xs text-red-600">{errors.phoneNumber}</p>}
          </div>

          <div className="flex gap-3 pt-2">
            <button type="button" onClick={onClose} className="btn-secondary flex-1 py-3.5" disabled={submitting}>Cancel</button>
            <button type="submit" disabled={submitting} className="btn-primary flex-[2] py-3.5 flex items-center justify-center gap-2">
              {submitting ? (
                <>
                  <span className="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin" />
                  Processing...
                </>
              ) : 'Pay now'}
            </button>
          </div>

          <div className="flex items-center justify-center gap-2 text-xs text-charcoal-500 pt-2">
            <Shield className="w-4 h-4" />
            <span>Secure payment powered by M-Pesa</span>
          </div>
        </form>
      </div>
    </div>
  );
}
