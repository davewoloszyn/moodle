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
 * Jest tests for the DiscussionCard component.
 *
 * @module     mod_forum/tests/discussionlist/components/DiscussionCard
 * @copyright  2026 Muhammad Arnaldo <muhammad.arnaldo@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {render, screen} from '@testing-library/react';
import DiscussionCard from '../../../src/discussionlist/components/DiscussionCard';
import type {DiscussionSummary} from '../../../src/discussionlist/types';

/**
 * Build a summary with only the fields the card reads.
 *
 * @param name The discussion name, as escaped HTML from the server.
 * @returns The summary.
 */
const makeSummary = (name: string): DiscussionSummary => ({
    id: 5,
    discussion: {
        id: 5,
        name,
        urls: {view: 'https://example.test/mod/forum/discuss.php?d=5'},
    },
}) as DiscussionSummary;

describe('DiscussionCard', () => {
    it('renders an article named by its title link', () => {
        render(<DiscussionCard summary={makeSummary('Exam format')} />);

        const article = screen.getByRole('article', {name: 'Exam format'});
        expect(article).toHaveClass('mod_forum-discussioncard');

        const link = screen.getByRole('link', {name: 'Exam format'});
        expect(article).toContainElement(link);
        expect(link).toHaveAttribute('href', 'https://example.test/mod/forum/discuss.php?d=5');
        expect(article).toHaveAttribute('aria-labelledby', link.id);
    });

    it('puts the title link in a heading', () => {
        render(<DiscussionCard summary={makeSummary('Exam format')} />);

        const heading = screen.getByRole('heading', {level: 2, name: 'Exam format'});
        expect(heading).toContainElement(screen.getByRole('link'));
    });

    it('renders the title link as the only link of the card', () => {
        render(<DiscussionCard summary={makeSummary('Exam format')} />);

        expect(screen.getAllByRole('link')).toHaveLength(1);
    });

    it('does not escape the already escaped name a second time', () => {
        render(<DiscussionCard summary={makeSummary('Q&amp;A session')} />);

        expect(screen.getByRole('article', {name: 'Q&A session'})).toBeInTheDocument();
        expect(screen.getByRole('link')).toHaveTextContent(/^Q&A session$/);
    });

    it('gives each card its own title id', () => {
        render(
            <>
                <DiscussionCard summary={makeSummary('First')} />
                <DiscussionCard summary={makeSummary('Second')} />
            </>
        );

        const [first, second] = screen.getAllByRole('link');
        expect(first.id).not.toBe(second.id);
        expect(screen.getByRole('article', {name: 'First'})).toBeInTheDocument();
        expect(screen.getByRole('article', {name: 'Second'})).toBeInTheDocument();
    });
});
