import { useState, useEffect } from 'react';
import { router } from '@inertiajs/react';
import { LimitGrid } from '@/Components/LimitGrid';
import { StickyActionBar } from '@/Components/StickyActionBar';
import { PaymentModal } from '@/Components/PaymentModal';
import { PaymentStatusView } from '@/Components/PaymentStatus';
import type { LimitOption, PaymentState, PaymentStatus } from '@/types';
import type { PageProps } from '@inertiajs/core';

interface HomeProps extends PageProps {
  limits: LimitOption[];
  notification: { message: string; subtext?: string };
}

export default function Home({ limits, notification }: HomeProps) {
  const [selectedId, setSelectedId] = useState<string | null>(limits[2]?.id || limits[0]?.id || null);
  const [modalOpen, setModalOpen] = useState(false);
  const [submitting, setSubmitting] = useState(false);
  const [paymentState, setPaymentState] = useState<PaymentState>({ type: 'idle' });

  const selectedOption = limits.find((l) => l.id === selectedId) || null;

  useEffect(() => {
    if (paymentState.type !== 'processing') return;

    const interval = setInterval(async () => {
      try {
        const res = await fetch(`/api/payments/status/${paymentState.transactionId}`);
        const data = await res.json();
        
        if (data.success) {
          const status: PaymentStatus = data.data;
          
          if (status.status === 'SUCCESS') {
            setPaymentState({ type: 'success', status });
            clearInterval(interval);
          } else if (status.status === 'FAILED') {
            setPaymentState({ type: 'failed', message: 'Payment was not completed' });
            clearInterval(interval);
          } else if (status.status === 'CANCELLED') {
            setPaymentState({ type: 'cancelled' });
            clearInterval(interval);
          } else if (status.status === 'TIMEOUT') {
            setPaymentState({ type: 'failed', message: 'Payment timed out. Please try again.' });
            clearInterval(interval);
          }
        }
      } catch (error) {
        console.error('Polling error:', error);
      }
    }, 2000);

    const timeout = setTimeout(() => {
      clearInterval(interval);
      setPaymentState({ type: 'failed', message: 'Payment timed out. Please try again.' });
    }, 120000);

    return () => {
      clearInterval(interval);
      clearTimeout(timeout);
    };
  }, [paymentState.type, paymentState.type === 'processing' ? paymentState.transactionId : '']);

  const handleContinue = () => {
    if (selectedOption) setModalOpen(true);
  };

  const handleSubmitPayment = async (data: { idNumber: string; phoneNumber: string }) => {
    if (!selectedOption) return;
    setSubmitting(true);
    
    try {
      const res = await fetch('/api/payments/stk-push', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          id_number: data.idNumber,
          phone_number: data.phoneNumber,
          limit_option_id: selectedOption.id,
        }),
      });

      const result = await res.json();

      if (result.success && result.transaction_id) {
        setModalOpen(false);
        setPaymentState({ type: 'processing', transactionId: result.transaction_id });
      } else {
        alert(result.message || 'Failed to initiate payment');
      }
    } catch (error) {
      alert('Payment failed');
    } finally {
      setSubmitting(false);
    }
  };

  const handleRetry = () => {
    setPaymentState({ type: 'idle' });
    if (selectedOption) setModalOpen(true);
  };

  const handleClose = () => {
    setPaymentState({ type: 'idle' });
  };

  return (
    <div className="min-h-screen bg-charcoal-50 pb-28">
      {notification && (
        <div className="p-4">
          <div className="bg-brand-600 text-white rounded-2xl p-4 shadow-lg animate-slide-down">
            <div className="flex items-start gap-3">
              <div className="flex-1 min-w-0">
                <p className="font-semibold text-sm leading-tight break-words">{notification.message}</p>
                {notification.subtext && <p className="text-xs mt-1 opacity-90">{notification.subtext}</p>}
              </div>
            </div>
          </div>
        </div>
      )}

      <div className="px-4 pt-2 pb-6 text-center">
        <h1 className="text-2xl font-bold text-charcoal-900 mb-2">Boost your Credit Boost limit</h1>
        <p className="text-sm text-charcoal-600 leading-relaxed max-w-md mx-auto">
          Choose your target limit and complete a secure payment to upgrade instantly.
        </p>
      </div>

      <div className="px-4">
        <LimitGrid options={limits} selectedId={selectedId} onSelect={setSelectedId} />
      </div>

      <StickyActionBar productName="Credit Boost" onContinue={handleContinue} disabled={!selectedOption} />

      <PaymentModal
        open={modalOpen}
        limitOption={selectedOption}
        onClose={() => setModalOpen(false)}
        onSubmit={handleSubmitPayment}
        submitting={submitting}
      />

      {paymentState.type !== 'idle' && (
        <PaymentStatusView state={paymentState} onRetry={handleRetry} onClose={handleClose} />
      )}
    </div>
  );
}
