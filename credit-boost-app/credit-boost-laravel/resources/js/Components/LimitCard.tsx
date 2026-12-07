import { clsx } from 'clsx';
import { formatCurrencyShort } from '@/utils/format';
import type { LimitOption } from '@/types';

interface LimitCardProps {
  option: LimitOption;
  selected: boolean;
  onSelect: (id: string) => void;
}

export function LimitCard({ option, selected, onSelect }: LimitCardProps) {
  return (
    <button
      onClick={() => onSelect(option.id)}
      className={clsx(
        'relative w-full text-left p-4 rounded-2xl border-2 transition-all duration-200',
        'focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2',
        selected ? 'border-brand-500 bg-brand-50 shadow-md' : 'border-charcoal-200 bg-white hover:border-charcoal-300 hover:shadow-sm'
      )}
      aria-pressed={selected}
    >
      {option.popular && (
        <div className="absolute -top-2.5 left-1/2 -translate-x-1/2">
          <span className="bg-amber-500 text-white text-[10px] font-bold px-2.5 py-1 rounded-full whitespace-nowrap shadow-sm">
            MOST POPULAR
          </span>
        </div>
      )}
      <div className={option.popular ? 'pt-2' : ''}>
        <p className="text-xs font-medium text-charcoal-500 uppercase tracking-wide mb-1">New Limit</p>
        <p className={clsx('text-xl font-bold mb-2', selected ? 'text-brand-600' : 'text-charcoal-900')}>
          {formatCurrencyShort(option.limit_amount)}
        </p>
        <p className="text-sm text-charcoal-600">
          Fee <span className="font-semibold text-charcoal-900">{formatCurrencyShort(option.fee_amount)}</span>
        </p>
      </div>
    </button>
  );
}
