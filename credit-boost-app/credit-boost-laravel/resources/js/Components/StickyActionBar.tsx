interface StickyActionBarProps {
  productName: string;
  onContinue: () => void;
  disabled: boolean;
}

export function StickyActionBar({ productName, onContinue, disabled }: StickyActionBarProps) {
  return (
    <div className="fixed bottom-0 left-0 right-0 bg-white border-t border-charcoal-200 p-4 safe-bottom z-40">
      <div className="max-w-2xl mx-auto flex items-center justify-between gap-4">
        <div className="flex-1 min-w-0">
          <p className="text-sm font-medium text-charcoal-600 truncate">{productName}</p>
        </div>
        <button
          onClick={onContinue}
          disabled={disabled}
          className="btn-primary px-6 py-3.5 text-sm whitespace-nowrap min-w-[180px]"
        >
          Continue to payment
        </button>
      </div>
    </div>
  );
}
