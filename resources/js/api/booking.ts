import type { Barber, Service, Slot } from '@/types/booking';

export async function fetchServices(): Promise<Service[]> {
    const res = await fetch(route('booking.services'));
    if (!res.ok) {
        throw new Error('Gagal memuat layanan.');
    }
    const data = await res.json();
    return (Array.isArray(data) ? data : []).map((s: any) => ({
        id: s.id,
        name: s.name,
        description: s.description ?? '',
        price: s.price,
        duration: s.duration,
        badge: s.name === 'Regular' ? 'Rekomendasi' : undefined,
    }));
}

export async function fetchBarbers(): Promise<Barber[]> {
    const res = await fetch(route('booking.barbers'));
    if (!res.ok) {
        throw new Error('Gagal memuat barber.');
    }
    const data = await res.json();
    return (Array.isArray(data) ? data : []).map((b: any) => ({
        id: b.id,
        name: b.name,
        specialty: b.specialty,
        isAnyone: false,
        offDays: b.offDays ?? [],
    }));
}

export async function fetchSlots(date: string, serviceId: number, barberId: number | null): Promise<Slot[]> {
    const params = new URLSearchParams({
        date,
        service_id: String(serviceId),
    });
    if (barberId !== null) {
        params.set('barber_id', String(barberId));
    }
    const res = await fetch(`${route('booking.slots')}?${params.toString()}`);
    if (!res.ok) {
        throw new Error('Gagal memuat jam.');
    }
    return await res.json();
}
