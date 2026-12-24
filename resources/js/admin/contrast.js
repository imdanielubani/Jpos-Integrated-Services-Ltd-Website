/**
 * Live WCAG contrast check for the branding colour pickers. The server
 * repeats the same check before anything is saved.
 */
export function luminance(hex) {
    const value = hex.replace('#', '');
    if (!/^[0-9a-fA-F]{6}$/.test(value)) return null;
    const channels = [0, 2, 4].map((i) => parseInt(value.slice(i, i + 2), 16) / 255);
    const [r, g, b] = channels.map((c) => (c <= 0.03928 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4));
    return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

export function contrastRatio(foreground, background) {
    const a = luminance(foreground);
    const b = luminance(background);
    if (a === null || b === null) return null;
    const [light, dark] = a > b ? [a, b] : [b, a];
    return Math.round(((light + 0.05) / (dark + 0.05)) * 100) / 100;
}

export function contrastChecker(colours = {}) {
    return {
        colours,
        ratio(foreground, background) {
            return contrastRatio(this.colours[foreground], this.colours[background]);
        },
        passes(foreground, background, minimum = 4.5) {
            const ratio = this.ratio(foreground, background);
            return ratio !== null && ratio >= minimum;
        },
    };
}
