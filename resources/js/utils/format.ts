export function formatPhone(digits: string): string {
    const groups: string[] = [];
    for (let i = 0; i < digits.length; i += 4) {
        groups.push(digits.slice(i, i + 4));
    }
    return groups.join(' ');
}
