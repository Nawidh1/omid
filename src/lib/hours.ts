export type HoursRow = { day: string; time: string };

export function parseHoursLine(text: string): HoursRow {
  const match = text.match(/^([^:]+):\s*(.+)$/);
  if (match) {
    return { day: match[1].trim(), time: match[2].trim() };
  }
  return { day: text, time: '' };
}

export function getHoursRows(
  weekday: string,
  saturday: string,
  sunday: string
): HoursRow[] {
  return [weekday, saturday, sunday].filter(Boolean).map(parseHoursLine);
}
