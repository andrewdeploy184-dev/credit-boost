import { LimitCard } from './LimitCard';
import type { LimitOption } from '@/types';

interface LimitGridProps {
  options: LimitOption[];
  selectedId: string | null;
  onSelect: (id: string) => void;
}

export function LimitGrid({ options, selectedId, onSelect }: LimitGridProps) {
  return (
    <div className="grid grid-cols-2 gap-3" role="radiogroup" aria-label="Select credit limit">
      {options.map((option) => (
        <LimitCard key={option.id} option={option} selected={selectedId === option.id} onSelect={onSelect} />
      ))}
    </div>
  );
}
