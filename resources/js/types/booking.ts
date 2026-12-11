export interface Service {
    id: string;
    name: string;
    description: string;
    price: number;
    duration: number;
    badge?: string;
}

export interface Barber {
    id: string;
    name: string;
    specialty: string | null;
    isAnyone: boolean;
    offDays: string[];
}

export interface TimeSlot {
    barberId: string;
    date: string;
    time: string;
    available: boolean;
}

export interface CustomerDetails {
    name: string;
    phone: string;
    style: string | null;
    note: string;
}

export interface BookingSelection {
    service: Service | null;
    barber: Barber | null;
    date: string | null;
    time: string | null;
    customer: CustomerDetails;
}

export interface BookingResult {
    code: string;
    service: Service;
    barber: Barber;
    date: string;
    time: string;
    customer: CustomerDetails;
    total: number;
}
