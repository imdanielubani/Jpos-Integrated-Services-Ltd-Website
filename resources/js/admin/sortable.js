/**
 * Reorders a list with up and down buttons (keyboard friendly) and keeps
 * hidden inputs in step so the new order is submitted with the form.
 */
export function moveItem(items, index, step) {
    const target = index + step;
    if (target < 0 || target >= items.length) return items;
    const next = [...items];
    [next[index], next[target]] = [next[target], next[index]];
    return next;
}

export function sortableList(items = []) {
    return {
        items,
        up(index) {
            this.items = moveItem(this.items, index, -1);
        },
        down(index) {
            this.items = moveItem(this.items, index, 1);
        },
    };
}
