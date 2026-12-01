import './world-tree.js';
import './auth-panel.js';

// Draw each reply tree's rail only as far as its last direct child card.
const drawReplyConnectors = () => {
    document.querySelectorAll('[data-reply-connectors]').forEach((container) => {
        const svg = container.querySelector(':scope > [data-reply-connector]');
        const path = svg?.querySelector('[data-reply-connector-path]');
        const cards = Array.from(container.children)
            .filter((child) => child.matches('.theatre-reply-node'))
            .map((node) => node.querySelector(':scope > .theatre-reply'))
            .filter((card) => card instanceof HTMLElement);

        if (!svg || !path || cards.length === 0) {
            return;
        }

        const containerBounds = container.getBoundingClientRect();
        const width = containerBounds.width;
        const height = containerBounds.height;

        if (width === 0 || height === 0) {
            return;
        }

        const railX = 0.5;
        const branches = cards.map((card) => {
            const bounds = card.getBoundingClientRect();

            return {
                // Carry the branch slightly over the card border to avoid a hairline gap.
                x: bounds.left - containerBounds.left + 1,
                y: bounds.top + bounds.height / 2 - containerBounds.top,
            };
        });
        const lastBranchY = branches[branches.length - 1].y;
        const pathSegments = [`M ${railX} 0 V ${lastBranchY}`];

        branches.forEach(({ x, y }) => {
            pathSegments.push(`M ${railX} ${y} H ${x}`);
        });

        svg.setAttribute('viewBox', `0 0 ${width} ${height}`);
        path.setAttribute('d', pathSegments.join(' '));
    });
};

let replyConnectorFrame = null;

const scheduleReplyConnectorDraw = () => {
    if (replyConnectorFrame !== null) {
        window.cancelAnimationFrame(replyConnectorFrame);
    }

    replyConnectorFrame = window.requestAnimationFrame(() => {
        drawReplyConnectors();
        replyConnectorFrame = null;
    });
};

drawReplyConnectors();
window.addEventListener('resize', scheduleReplyConnectorDraw);
document.addEventListener('toggle', scheduleReplyConnectorDraw, true);

if ('ResizeObserver' in window) {
    const replyConnectorObserver = new ResizeObserver(scheduleReplyConnectorDraw);

    document.querySelectorAll('.theatre-reply, [data-reply-connectors]').forEach((element) => {
        replyConnectorObserver.observe(element);
    });
}

// Intercept vote forms so scores and selected vote buttons update without a page reload.
document.addEventListener('submit', async (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.matches('[data-vote-form]')) {
        return;
    }

    event.preventDefault();

    const control = form.closest('[data-vote-control]');

    if (!control || control.dataset.votePending === 'true') {
        return;
    }

    const buttons = Array.from(control.querySelectorAll('[data-vote-button]'));
    const score = control.querySelector('[data-vote-score]');
    const status = document.querySelector('[data-vote-status]');

    control.dataset.votePending = 'true';
    buttons.forEach((button) => {
        button.disabled = true;
    });

    try {
        const response = await fetch(form.action, {
            method: form.method.toUpperCase(),
            body: new FormData(form),
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'The vote could not be saved.');
        }

        if (score) {
            score.textContent = String(result.score);
        }

        buttons.forEach((button) => {
            const voteType = button.form?.querySelector('input[name="vote_type"]')?.value;
            const isActive = result.user_vote !== null && Number(result.user_vote) === Number(voteType);

            button.classList.toggle('is-active', isActive);
            button.setAttribute('aria-pressed', String(isActive));
        });

        if (status) {
            status.textContent = result.message || 'Vote updated.';
        }
    } catch {
        if (status) {
            status.textContent = 'Your vote could not be saved. Please try again.';
        }
    } finally {
        delete control.dataset.votePending;
        buttons.forEach((button) => {
            button.disabled = false;
        });
    }
});
