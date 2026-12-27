export interface Service {
    id: number;
    name: string;
    description: string;
    price: number;
    duration: number;
    badge?: string;
}

export interface Barber {
    id: string | number;
    name: string;
    specialty: string | null;
    isAnyone: boolean;
    offDays: string[];
}

export interface CustomerDetails {
    name: string;
    phone: string;
}

export interface Slot {
    time: string;
    start_at: string;
    end_at: string;
    barber_id: number;
    barber_name: string;
    available: boolean;
}

export interface BookingSelection {
    service: Service | null;
    barber: Barber | null;
    date: string | null;
    time: string | null;
    customer: CustomerDetails;
}

export interface BookingSummary {
    code: string;
    service: {
        name: string;
        price: number;
        duration: number;
    };
    barber: {
        name: string;
    };
    date: string;
    time: string;
    price: number;
    duration: number;
    customer: {
        name: string;
        phone: string;
    };
}
