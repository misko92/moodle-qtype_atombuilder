// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * The atom builder: taps add electrons to the shells of a Bohr diagram, or arrows to the boxes of an orbital diagram.
 *
 * @module     qtype_atombuilder/builder
 * @copyright  2026 Lukasz Miskowicz
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** The symbols of the particles in the nucleus. */
const SYMBOLS = {p: 'p⁺', n: 'n⁰'};
const ARROWS = ['', '↑', '↑↓'];
/** The most electrons in one shell, the same as atom::MOST. */
const MOST = 18;

/**
 * Starts one question.
 *
 * @param {string} id of the element around the question
 */
export const init = (id) => {
    const root = document.getElementById(id);
    if (!root) {
        return;
    }
    const field = root.querySelector('[data-region="diagram"]');
    const count = root.querySelector('[data-region="count"]');
    const picture = root.querySelector('svg');
    const orbitals = root.querySelector('.qtype_atombuilder_orbitals');
    // One entry per shell or sublevel: "2" electrons in a shell, "211" in the three boxes of a p sublevel.
    let parts = root.dataset.start.split(',');

    /** Draws the electrons evenly around each shell, the same way as the renderer. */
    const drawShells = () => {
        picture.querySelectorAll('[data-shell]').forEach((shell) => {
            const index = shell.dataset.shell;
            const number = Number(parts[index]);
            const radius = Number(shell.dataset.radius);
            shell.classList.toggle('qtype_atombuilder_empty', !number);
            shell.querySelector('.qtype_atombuilder_electrons').replaceChildren(...Array.from({length: number}, (_, i) => {
                const electron = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
                const angle = 2 * Math.PI * i / number;
                electron.setAttribute('cx', 160 + radius * Math.sin(angle));
                electron.setAttribute('cy', 160 - radius * Math.cos(angle));
                electron.setAttribute('r', 7.5);
                return electron;
            }));
            root.querySelector(`[data-number="${index}"]`).textContent = number;
        });
    };

    /** Writes the arrows in the boxes. */
    const drawBoxes = () => {
        const states = JSON.parse(orbitals.dataset.states);
        orbitals.querySelectorAll('[data-box]').forEach((box) => {
            const number = parts[box.dataset.part][box.dataset.box];
            box.firstElementChild.textContent = ARROWS[number];
            box.setAttribute('aria-label', `${box.dataset.label}: ${states[number]}`);
        });
    };

    /** Shows the diagram, and lets the quiz save it. */
    const changed = () => {
        if (picture) {
            drawShells();
        } else {
            drawBoxes();
        }
        const total = parts.reduce((sum, part) => sum + (picture ? Number(part) : [...part].reduce((a, b) => a + Number(b), 0)), 0);
        if (count) {
            count.textContent = total;
        }
        field.value = total ? parts.join(',') : '';
        field.dispatchEvent(new Event('change', {bubbles: true}));
    };

    const step = (shell, by) => {
        parts[shell] = String(Math.min(Math.max(Number(parts[shell]) + by, 0), MOST));
        changed();
    };

    const actions = {
        shell: (button) => step(button.dataset.shell, Number(button.dataset.step)),
        // A tap goes from empty to one arrow, to two arrows, and back to empty.
        box: (button) => {
            const boxes = [...parts[button.dataset.part]];
            boxes[button.dataset.box] = (Number(boxes[button.dataset.box]) + 1) % ARROWS.length;
            parts[button.dataset.part] = boxes.join('');
            changed();
        },
        clear: () => {
            parts = parts.map((part) => '0'.repeat(picture ? 1 : part.length));
            changed();
        },
    };

    root.addEventListener('click', (e) => {
        const button = e.target.closest('button[data-action]');
        const ring = e.target.closest('.qtype_atombuilder_hit');
        if (button) {
            actions[button.dataset.action](button);
        } else if (ring) {
            step(ring.parentNode.dataset.shell, 1);
        }
    });

    // The numbers in the nucleus follow the boxes.
    root.addEventListener('input', (e) => {
        const letter = e.target.dataset.nucleus;
        if (letter) {
            picture.querySelector(`[data-region="${letter}"]`).textContent = `${e.target.value.trim() || '?'} ${SYMBOLS[letter]}`;
        }
    });
    root.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && e.target.matches('input')) {
            // Without this, Enter would leave the page.
            e.preventDefault();
        }
    });
};
