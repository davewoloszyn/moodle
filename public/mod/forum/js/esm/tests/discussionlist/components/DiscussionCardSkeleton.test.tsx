// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Jest tests for the DiscussionCardSkeleton component.
 *
 * @module     mod_forum/tests/discussionlist/components/DiscussionCardSkeleton
 * @copyright  2026 Muhammad Arnaldo <muhammad.arnaldo@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {render} from '@testing-library/react';
import DiscussionCardSkeleton from '../../../src/discussionlist/components/DiscussionCardSkeleton';

describe('DiscussionCardSkeleton', () => {
    it('renders a card shell hidden from assistive technology', () => {
        const {container} = render(<DiscussionCardSkeleton />);

        const root = container.querySelector('.mod_forum-discussioncard-skeleton');
        expect(root).toHaveAttribute('aria-hidden', 'true');
        expect(root?.querySelector('.mod_forum-card')).toBeInTheDocument();
    });

    it('renders one bar for each part of the card, in the order of the card', () => {
        const {container} = render(<DiscussionCardSkeleton />);

        const bars = [...container.querySelectorAll('.mod_forum-discussioncard-skeleton-bar')];
        const parts = bars.map(bar => [...bar.classList]
            .find(name => name.startsWith('mod_forum-discussioncard-skeleton-') && name !== 'mod_forum-discussioncard-skeleton-bar'));
        expect(parts).toEqual([
            'mod_forum-discussioncard-skeleton-title',
            'mod_forum-discussioncard-skeleton-title-second',
            'mod_forum-discussioncard-skeleton-avatar',
            'mod_forum-discussioncard-skeleton-author',
            'mod_forum-discussioncard-skeleton-group',
            'mod_forum-discussioncard-skeleton-replies',
        ]);
    });

    it('renders pulsing placeholder blocks without text or inline styles', () => {
        const {container} = render(<DiscussionCardSkeleton />);

        const root = container.querySelector('.mod_forum-discussioncard-skeleton');
        expect(root?.querySelectorAll('.bg-pulse-grey').length).toBeGreaterThan(0);
        expect(root).toHaveTextContent('');
        expect(root?.querySelectorAll('[style]')).toHaveLength(0);
    });
});
