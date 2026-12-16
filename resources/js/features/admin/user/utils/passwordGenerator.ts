const LETTERS = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz';
const NUMBERS = '0123456789';
const SYMBOLS = '!@#$%^&*()-_=+[]{}';

export const USER_PASSWORD_PATTERN = /^(?=.*[A-Za-z])(?=.*\d).{8,20}$/;

function pickRandomChar(pool: string): string {
    if (typeof crypto !== 'undefined' && typeof crypto.getRandomValues === 'function') {
        const array = new Uint32Array(1);
        crypto.getRandomValues(array);

        return pool.charAt((array[0] ?? 0) % pool.length);
    }

    return pool.charAt(Math.floor(Math.random() * pool.length));
}

export function generateUserPassword(
    length = 12,
    includeLetters = true,
    includeNumbers = true,
    includeSymbols = true,
): string {
    const pools: string[] = [];
    if (includeLetters) pools.push(LETTERS);
    if (includeNumbers) pools.push(NUMBERS);
    if (includeSymbols) pools.push(SYMBOLS);

    if (pools.length === 0) {
        return '';
    }

    const chars: string[] = pools.map((pool) => pickRandomChar(pool));
    const combinedPool = pools.join('');

    while (chars.length < length) {
        chars.push(pickRandomChar(combinedPool));
    }

    for (let i = chars.length - 1; i > 0; i -= 1) {
        const swapIndex =
            typeof crypto !== 'undefined' && typeof crypto.getRandomValues === 'function'
                ? (() => {
                      const arr = new Uint32Array(1);
                      crypto.getRandomValues(arr);

                      return (arr[0] ?? 0) % (i + 1);
                  })()
                : Math.floor(Math.random() * (i + 1));

        const current = chars[i] ?? '';
        const swapped = chars[swapIndex] ?? '';
        chars[i] = swapped;
        chars[swapIndex] = current;
    }

    return chars.join('');
}
