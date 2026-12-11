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
 * Jest tests for the local Card placeholder.
 *
 * @module     mod_forum/tests/local/mds/Card
 * @copyright  2026 Muhammad Arnaldo <muhammad.arnaldo@moodle.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {render, screen} from '@testing-library/react';
import {Card} from '../../../src/local/mds/Card';

describe('Card', () => {
    it('renders its children inside the card root', () => {
        render(<Card data-testid='card'>Content</Card>);

        const card = screen.getByTestId('card');
        expect(card).toHaveClass('mod_forum-card');
        expect(card).toHaveTextContent('Content');
    });

    it('merges the given class name with its own', () => {
        render(<Card data-testid='card' className='extra' />);

        expect(screen.getByTestId('card')).toHaveClass('mod_forum-card', 'extra');
    });

    it('passes other HTML attributes to the root', () => {
        render(<Card data-testid='card' id='mycard' aria-label='Label' />);

        const card = screen.getByTestId('card');
        expect(card).toHaveAttribute('id', 'mycard');
        expect(card).toHaveAttribute('aria-label', 'Label');
    });
});
