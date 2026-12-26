const INTERVAL_MINUTES = 30;

export function getDaySchedule(date: string): { startMinutes: number; endMinutes: number; closed: boolean } {
  const day = new Date(`${date}T12:00:00`).getDay();
  if (day === 0) return { startMinutes: 0, endMinutes: 0, closed: true };
  if (day === 6) return { startMinutes: 9 * 60, endMinutes: 18 * 60, closed: false };
  return { startMinutes: 9 * 60, endMinutes: 19 * 60, closed: false };
}

export function getAvailableTimeSlots(date: string, bookedSlots: string[]): string[] {
  const schedule = getDaySchedule(date);
  if (schedule.closed) return [];

  const available: string[] = [];
  const isToday = date === new Date().toISOString().split('T')[0];
  const now = new Date();

  for (let minutes = schedule.startMinutes; minutes < schedule.endMinutes; minutes += INTERVAL_MINUTES) {
    const hour = Math.floor(minutes / 60);
    const minute = minutes % 60;
    const timeSlot = `${String(hour).padStart(2, '0')}:${String(minute).padStart(2, '0')}`;

    if (bookedSlots.includes(timeSlot)) continue;

    if (isToday) {
      const slotDate = new Date(`${date}T${timeSlot}:00`);
      if (slotDate <= now) continue;
    }

    available.push(timeSlot);
  }

  return available;
}

export function formatTimeForDb(time: string): string | null {
  const match = time.match(/^(\d{1,2}):(\d{2})/);
  if (!match) return null;
  return `${match[1].padStart(2, '0')}:${match[2].padStart(2, '0')}:00`;
}

export function formatTimeFromDb(time: string): string {
  return time.substring(0, 5);
}

export function generateCouponCode(): string {
  const letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
  const numbers = '0123456789';
  let code = 'LOYAL';
  for (let i = 0; i < 3; i++) code += letters[Math.floor(Math.random() * letters.length)];
  for (let i = 0; i < 3; i++) code += numbers[Math.floor(Math.random() * numbers.length)];
  return code;
}

export function serviceSlug(name: string): string {
  return `service-${name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)/g, '')}`;
}

export function getLoyaltyProgress(visitCount: number) {
  const nextMilestone = Math.ceil(visitCount / 5) * 5 || 5;
  const visitsNeeded = nextMilestone - visitCount;
  return {
    totalVisits: visitCount,
    nextMilestone,
    visitsNeeded,
    progressPercentage: (visitCount % 5) * 20,
    currentCycle: visitCount % 5,
    isMilestoneReached: visitsNeeded === 0,
  };
}
