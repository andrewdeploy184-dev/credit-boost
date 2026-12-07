export interface LimitOption {
  id: string;
  limit_amount: number;
  fee_amount: number;
  popular: boolean;
  sort_order: number;
}

export interface PaymentStatus {
  id: string;
  transaction_reference: string;
  status: 'PENDING' | 'SUCCESS' | 'FAILED' | 'CANCELLED' | 'TIMEOUT';
  amount: number;
  fee_amount: number;
  mpesa_receipt_number?: string;
  limit_amount: number;
  boost_status?: string;
  created_at: string;
}

export type PaymentState =
  | { type: 'idle' }
  | { type: 'processing'; transactionId: string }
  | { type: 'success'; status: PaymentStatus }
  | { type: 'failed'; message: string }
  | { type: 'cancelled' };
