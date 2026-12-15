@core @core_course @javascript
Feature: Manage course learning outcomes from the learning outcomes page
  In order to describe what students should achieve
  As a teacher
  I can add, edit and remove learning outcomes without leaving the learning outcomes page

  Background:
    Given the following "course" exists:
      | fullname  | Course 1 |
      | shortname | C1       |
      | category  | 0        |
    And the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | 1        | teacher1@example.com |
      | student1 | Student   | 1        | student1@example.com |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
      | student1 | C1     | student        |
    And the following config values are set as admin:
      | enableoutcomes | 1 |
    And the following "scales" exist:
      | name    | scale            |
      | Scale 1 | Needs work, Good |

  Scenario: The add, import and export controls do not depend on edit mode
    Given I am on the "Course 1" "Course" page logged in as "teacher1"
    When I navigate to "Learning outcomes" in current page administration
    # The controls are scoped to the action bar because the message drawer, which every page
    # carries, has a hidden button of its own labelled "Add".
    Then "Add" "button" should exist in the ".learningoutcomes-action-bar" "css_element"
    And "Import" "link" should exist in the ".learningoutcomes-action-bar" "css_element"
    And "Export" "link" should exist in the ".learningoutcomes-action-bar" "css_element"
    And I turn editing mode on
    And "Add" "button" should exist in the ".learningoutcomes-action-bar" "css_element"
    And "Import" "link" should exist in the ".learningoutcomes-action-bar" "css_element"
    And "Export" "link" should exist in the ".learningoutcomes-action-bar" "css_element"

  Scenario: The menu on each learning outcome does not depend on edit mode
    Given the following "grade outcomes" exist:
      | fullname     | shortname | course |
      | Menu outcome | menu      | C1     |
    And I am on the "Course 1" "Course" page logged in as "teacher1"
    When I navigate to "Learning outcomes" in current page administration
    Then "Actions for learning outcome Menu outcome" "button" should exist
    And I turn editing mode on
    And "Actions for learning outcome Menu outcome" "button" should exist

  Scenario: A student never sees the management controls
    Given the following "grade outcomes" exist:
      | fullname        | shortname | course |
      | Student outcome | student   | C1     |
    And I am on the "Course 1" "Course" page logged in as "student1"
    When I navigate to "Learning outcomes" in current page administration
    Then ".learningoutcomes-action-bar" "css_element" should not exist
    And "Actions for learning outcome Student outcome" "button" should not exist

  Scenario: A student is told a course has no learning outcomes rather than asked to add some
    Given I am on the "Course 1" "Course" page logged in as "student1"
    When I navigate to "Learning outcomes" in current page administration
    # The introduction explains what the page is for, even before the course has any learning outcomes.
    Then I should see "Learning outcomes describe what you'll be able to do by the end of this course."
    And I should see "This course has no learning outcomes yet"
    And I should see "Once your teacher adds them, they'll appear here."
    And I should not see "Start by adding what students should be able to do by the end of the course."

  Scenario: Teacher adds a course learning outcome without a scale
    Given I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    And I should see "Manage the learning outcomes for this course."
    And I should see "This course has no learning outcomes yet"
    And I should see "Start by adding what students should be able to do by the end of the course."
    And I should not see "Once your teacher adds them, they'll appear here."
    When I click on "Add" "button"
    And I click on "Course learning outcome" "button"
    And I set the following fields to these values:
      | Title      | Explains energy flow through trophic levels |
      | Short name | energyflow                                  |
    And I click on "Save" "button" in the "Add course learning outcome" "dialogue"
    Then I should see "Explains energy flow through trophic levels"
    And I should not see "This course has no learning outcomes yet"

  Scenario: Teacher adds a course learning outcome with a scale
    Given I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    When I click on "Add" "button"
    And I click on "Course learning outcome" "button"
    And I set the following fields to these values:
      | Title           | Evaluates trade-offs in a conservation decision |
      | Short name      | tradeoffs                                       |
      | Scale (Optional) | Scale 1                                        |
    And I click on "Save" "button" in the "Add course learning outcome" "dialogue"
    Then I should see "Evaluates trade-offs in a conservation decision"

  Scenario: Title and short name are required
    Given I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    When I click on "Add" "button"
    And I click on "Course learning outcome" "button"
    And I click on "Save" "button" in the "Add course learning outcome" "dialogue"
    Then I should see "Required" in the "Add course learning outcome" "dialogue"

  Scenario: Closing an unchanged learning outcome does not ask for confirmation
    Given I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    When I click on "Add" "button"
    And I click on "Course learning outcome" "button"
    And I click on "Close" "button" in the "Add course learning outcome" "dialogue"
    Then I should not see "Discard learning outcome?"
    And "Add course learning outcome" "dialogue" should not exist

  Scenario: Closing a learning outcome with unsaved changes asks for confirmation
    Given I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    And I click on "Add" "button"
    And I click on "Course learning outcome" "button"
    And I set the field "Title" to "Describes the carbon cycle"
    # Keep editing leaves the teacher where they were, with what they entered still in the form.
    When I click on "Close" "button" in the "Add course learning outcome" "dialogue"
    Then I should see "Discard learning outcome?"
    And I click on "Keep editing" "button" in the "Discard learning outcome?" "dialogue"
    And the field "Title" matches value "Describes the carbon cycle"
    # Discard closes the form and throws away what was entered.
    And I click on "Close" "button" in the "Add course learning outcome" "dialogue"
    And I click on "Discard" "button" in the "Discard learning outcome?" "dialogue"
    And "Add course learning outcome" "dialogue" should not exist
    And I should not see "Describes the carbon cycle"

  Scenario: Cancelling a learning outcome with unsaved changes asks for confirmation
    Given I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    And I click on "Add" "button"
    And I click on "Course learning outcome" "button"
    And I set the field "Title" to "Describes the carbon cycle"
    When I click on "Cancel" "button" in the "Add course learning outcome" "dialogue"
    Then I should see "Discard learning outcome?"
    And I click on "Discard" "button" in the "Discard learning outcome?" "dialogue"
    And "Add course learning outcome" "dialogue" should not exist
    And I should not see "Describes the carbon cycle"

  Scenario: Teacher edits a course learning outcome
    Given the following "grade outcomes" exist:
      | fullname         | shortname | course |
      | Original outcome | original  | C1     |
    And I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    When I click on "Actions for learning outcome Original outcome" "button"
    And I click on "Edit" "button"
    And I set the field "Title" to "Renamed outcome"
    And I click on "Save" "button" in the "Edit course learning outcome" "dialogue"
    Then I should see "Renamed outcome"
    And I should not see "Original outcome"

  Scenario: Teacher deletes a course learning outcome
    Given the following "grade outcomes" exist:
      | fullname           | shortname | course |
      | Outcome to delete  | todelete  | C1     |
    And I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    When I click on "Actions for learning outcome Outcome to delete" "button"
    # Scoped to the open menu because the message drawer, which every page carries, has hidden
    # buttons of its own labelled "Delete", "Remove" and "OK".
    And I click on "Delete" "button" in the ".mds-dropdown-menu" "css_element"
    And I should see "Delete course learning outcome?"
    And I click on "Delete" "button" in the "Delete course learning outcome?" "dialogue"
    Then I should not see "Outcome to delete"
    # It was the only learning outcome, so the page reloads to show the empty state again.
    And I should see "This course has no learning outcomes yet"

  Scenario: The teacher is told when the site has no site-wide learning outcomes to link
    Given I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    When I click on "Add" "button"
    And I click on "Site-wide learning outcome" "button"
    # The picker is never opened, because there would be nothing in it to choose.
    Then I should see "Your site doesn't have any site-wide learning outcomes yet"
    And I should see "When your site administrator adds them, they'll appear here."
    And "Add site-wide learning outcome" "dialogue" should not exist
    And I click on "OK" "button" in the "Your site doesn't have any site-wide learning outcomes yet" "dialogue"
    And I should not see "Your site doesn't have any site-wide learning outcomes yet"

  Scenario: Teacher links and unlinks site-wide learning outcomes
    Given the following "grade outcomes" exist:
      | fullname              | shortname |
      | Site-wide outcome one | sitewide1 |
      | Site-wide outcome two | sitewide2 |
    And I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    When I click on "Add" "button"
    And I click on "Site-wide learning outcome" "button"
    And I set the field "Site-wide outcome one" to "1"
    And I click on "Save" "button" in the "Add site-wide learning outcome" "dialogue"
    Then I should see "Site-wide outcome one"
    And I should not see "Site-wide outcome two"
    And I click on "Actions for learning outcome Site-wide outcome one" "button"
    And I click on "Remove" "button" in the ".mds-dropdown-menu" "css_element"
    And I should see "Remove site-wide learning outcome?"
    And I click on "Remove" "button" in the "Remove site-wide learning outcome?" "dialogue"
    And I should not see "Site-wide outcome one"

  Scenario: The modal only offers the site-wide learning outcomes the course does not use yet
    Given the following "grade outcomes" exist:
      | fullname              | shortname |
      | Site-wide outcome one | sitewide1 |
      | Site-wide outcome two | sitewide2 |
    And I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    And I click on "Add" "button"
    And I click on "Site-wide learning outcome" "button"
    And I set the field "Site-wide outcome one" to "1"
    And I click on "Save" "button" in the "Add site-wide learning outcome" "dialogue"
    When I click on "Add" "button"
    And I click on "Site-wide learning outcome" "button"
    # The one the course now uses is left out.
    Then I should not see "Site-wide outcome one" in the "Add site-wide learning outcome" "dialogue"
    And I should see "Site-wide outcome two" in the "Add site-wide learning outcome" "dialogue"
    And I set the field "Site-wide outcome two" to "1"
    And I click on "Save" "button" in the "Add site-wide learning outcome" "dialogue"
    And I click on "Add" "button"
    And I click on "Site-wide learning outcome" "button"
    # When the course already uses all site-wide outcomes, the picker is replaced by a notice.
    And I should see "This course already has all site-wide learning outcomes"
    And I should see "Only your site administrator can add more"
    And "Add site-wide learning outcome" "dialogue" should not exist
    And I click on "OK" "button" in the "This course already has all site-wide learning outcomes" "dialogue"
    And I should not see "This course already has all site-wide learning outcomes"

  Scenario: A site-wide learning outcome removed from the course is offered again without a reload
    Given the following "grade outcomes" exist:
      | fullname           | shortname | course |
      | Course outcome one | course1   | C1     |
    And the following "grade outcomes" exist:
      | fullname              | shortname |
      | Site-wide outcome one | sitewide1 |
    And I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    And I click on "Add" "button"
    And I click on "Site-wide learning outcome" "button"
    And I set the field "Site-wide outcome one" to "1"
    And I click on "Save" "button" in the "Add site-wide learning outcome" "dialogue"
    # The course now uses the only site-wide learning outcome, so there is nothing left to add.
    And I click on "Actions for learning outcome Site-wide outcome one" "button"
    And I click on "Remove" "button" in the ".mds-dropdown-menu" "css_element"
    And I click on "Remove" "button" in the "Remove site-wide learning outcome?" "dialogue"
    And I should not see "Site-wide outcome one"
    # The course keeps its own learning outcome, so the page is not reloaded by the removal.
    When I click on "Add" "button"
    And I click on "Site-wide learning outcome" "button"
    # The removed one can be added again, so the picker opens rather than the notice.
    Then I should see "Site-wide outcome one" in the "Add site-wide learning outcome" "dialogue"
    And I should not see "This course already has all site-wide learning outcomes"

  Scenario: Searching narrows the list of site-wide learning outcomes
    Given the following "grade outcomes" exist:
      | fullname                | shortname |
      | Analyses data carefully | analyses  |
      | Writes clear reports    | writes    |
    And I am on the "Course 1" "Course" page logged in as "teacher1"
    And I navigate to "Learning outcomes" in current page administration
    When I click on "Add" "button"
    And I click on "Site-wide learning outcome" "button"
    And I set the field "Search learning outcomes" to "Analyses"
    Then I should see "Analyses data carefully" in the "Add site-wide learning outcome" "dialogue"
    And I should not see "Writes clear reports" in the "Add site-wide learning outcome" "dialogue"

  Scenario: A learning outcome without a scale can be deleted even when an activity is linked to it
    Given the following "activities" exist:
      | activity | course | name       | idnumber |
      | assign   | C1     | Assignment | assign1  |
    And the following "grade outcomes" exist:
      | fullname       | shortname | course |
      | Mapped outcome | mapped    | C1     |
    And I am on the "Course 1" "Course" page logged in as "teacher1"
    And I map the following outcomes to activities:
      | outcome | activity idnumber |
      | mapped  | assign1           |
    And I navigate to "Learning outcomes" in current page administration
    When I click on "Actions for learning outcome Mapped outcome" "button"
    And I click on "Delete" "button" in the ".mds-dropdown-menu" "css_element"
    Then I should see "unlink it from 1 activity"
    And I click on "Delete" "button" in the "Delete course learning outcome?" "dialogue"
    And I should not see "Mapped outcome"
    # The activity itself stays in the course.
    And I am on the "Course 1" "Course" page
    And I should see "Assignment"
