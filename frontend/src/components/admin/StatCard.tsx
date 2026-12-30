import Icon, { type IconName } from "./Icon";

export default function StatCard({ label, value, hint, icon, tone = "brand" }: {
  label: string; value: string | number; hint?: string; icon: IconName; tone?: "brand" | "amber" | "blue" | "rose";
}) {
  const tones = {
    brand: "bg-teal-50 text-teal-700",
    amber: "bg-amber-50 text-amber-700",
    blue: "bg-blue-50 text-blue-700",
    rose: "bg-rose-50 text-rose-700",
  };

  return (
    <div className="card flex items-start justify-between gap-3 p-5">
      <div>
        <p className="text-sm text-gray-500">{label}</p>
        <p className="mt-1.5 text-2xl font-bold tabular-nums text-gray-900">{value}</p>
        {hint && <p className="mt-1 text-xs text-gray-500">{hint}</p>}
      </div>
      <span className={`flex h-10 w-10 shrink-0 items-center justify-center rounded-lg ${tones[tone]}`}>
        <Icon name={icon} className="h-5 w-5" />
      </span>
    </div>
  );
}
