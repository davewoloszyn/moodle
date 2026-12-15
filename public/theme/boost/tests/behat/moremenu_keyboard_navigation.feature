@core @theme_boost @javascript
Feature: Keyboard navigation of the primary navigation "More" menu
  In order to use the collapsed primary navigation with a keyboard
  As a user
  I need to be able to open, navigate and close a submenu inside the "More" menu

  Background:
    Given I log in as "admin"
    And I navigate to "Appearance > Advanced theme settings" in site administration
    And I set the field "Custom menu items" to multiline:
      """
      Library|https://example.org/library
      Courses
      -All courses|/course/
      -Course search|/course/search.php
      Archive|https://example.org/archive
      Resources
      -Glossary|https://example.org/glossary
      -Handbook|https://example.org/handbook
      """
    And I press "Save changes"
    And I change viewport size to "1000x800"
    And I am on homepage

  Scenario: Up and Down Arrow move through the "More" menu's own items without opening submenus
    When I click on "More" "link" in the "Site navigation" "navigation"
    And I press the down key
    And I press the end key
    And the focused element is "Resources" "link"
    And I press the up key
    And the focused element is "Archive" "link"
    And I press the up key
    And the focused element is "Courses" "link"
    And I press the down key
    And the focused element is "Archive" "link"
    And the "aria-expanded" attribute of "Courses" "link" should contain "false"
    And I press the home key
    And I press the up key
    Then the focused element is "Resources" "link"

  Scenario: Right Arrow opens a submenu, Up and Down Arrow stay inside it, and Left Arrow closes it
    When I click on "More" "link" in the "Site navigation" "navigation"
    And I press the down key
    And I press the end key
    And the focused element is "Resources" "link"
    And I press the right key
    And the focused element is "Glossary" "link"
    And I press the down key
    And the focused element is "Handbook" "link"
    And I press the down key
    And the focused element is "Glossary" "link"
    And I press the up key
    And the focused element is "Handbook" "link"
    And I press the left key
    And the focused element is "Resources" "link"
    Then the "aria-expanded" attribute of "Resources" "link" should contain "false"

  Scenario: Enter or Space opens a submenu and Escape closes it, leaving the "More" menu open
    When I click on "More" "link" in the "Site navigation" "navigation"
    And I press the down key
    And I press the end key
    And I press the up key
    And I press the up key
    And the focused element is "Courses" "link"
    And I press the enter key
    And the focused element is "All courses" "link"
    And I press the up key
    And the focused element is "Course search" "link"
    And I press the escape key
    And the focused element is "Courses" "link"
    And the "aria-expanded" attribute of "Courses" "link" should contain "false"
    And I press the down key
    And I press the down key
    And I press the space key
    Then the focused element is "Glossary" "link"

  Scenario: Right or Left Arrow on an item without a submenu closes the menus and moves along the menubar
    When I click on "More" "link" in the "Site navigation" "navigation"
    And I press the down key
    And I press the end key
    And I press the right key
    And the focused element is "Glossary" "link"
    # Right Arrow wraps to the first menubar item, so Left Arrow from there returns to "More".
    And I press the right key
    And "Glossary" "link" should not be visible
    And "Resources" "link" should not be visible
    And I press the left key
    And the focused element is "More" "link" in the "Site navigation" "navigation"
    And I press the down key
    And the "aria-expanded" attribute of "Resources" "link" should contain "false"
    And I press the left key
    And "Resources" "link" should not be visible
    Then the focused element is "Library" "link"

  Scenario: Moving focus past a submenu opened with the mouse closes it
    When I click on "More" "link" in the "Site navigation" "navigation"
    And I click on "Resources" "link"
    And "Glossary" "link" should be visible
    And I press the up key
    Then the focused element is "Archive" "link"
    And the "aria-expanded" attribute of "Resources" "link" should contain "false"
    And "Glossary" "link" should not be visible

  Scenario: Opening the "More" menu with Up Arrow focuses its own last item
    When I click on "More" "link" in the "Site navigation" "navigation"
    And I press the escape key
    And I press the up key
    Then the focused element is "Resources" "link"

  Scenario: Arrow key navigation of the user menu wraps at both ends
    When I click on "User menu" "button"
    And I press the down key
    And the focused element is "Profile" "link"
    And I press the down key
    And the focused element is "Grades" "link"
    And I press the up key
    And the focused element is "Profile" "link"
    And I press the up key
    Then the focused element is "Log out" "link"
