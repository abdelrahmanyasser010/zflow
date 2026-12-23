export const TAB_KEYS = ['ArrowRight', 'ArrowLeft', 'Home', 'End'];

export function isTabNavigationKey(pressedKey) {
    return TAB_KEYS.includes(pressedKey);
}

export function resolveTabKey(keys, currentKey, pressedKey) {
    if (!Array.isArray(keys) || keys.length === 0) {
        return null;
    }

    const index = keys.indexOf(currentKey);
    const current = index === -1 ? 0 : index;

    switch (pressedKey) {
        case 'ArrowRight':
            return keys[(current + 1) % keys.length];
        case 'ArrowLeft':
            return keys[(current - 1 + keys.length) % keys.length];
        case 'Home':
            return keys[0];
        case 'End':
            return keys[keys.length - 1];
        default:
            return null;
    }
}
