@mod @mod_glossary
Feature: A teacher can choose whether to provide a printer-friendly glossary entries list
  In order to print glossaries easily
  As a user
  I need to provide users a different view to print the glossary contents

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email |
      | teacher1 | Teacher | 1 | teacher1@example.com |
      | student1 | Student | 1 | student1@example.com |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1 | 0 |
    And the following "course enrolments" exist:
      | user | course | role |
      | teacher1 | C1 | editingteacher |
      | student1 | C1 | student |

  @javascript @accessibility
  Scenario Outline: Printer-friendly glossary view enabled
    Given the following "activity" exists:
      | course         | C1                        |
      | activity       | glossary                  |
      | name           | Test glossary name        |
      | idnumber       | glossary1                 |
      | intro          | Test glossary description |
      | allowprintview | 1                         |
      | displayformat  | <format>                  |
    # The concept is lower case, so the "J" heading can only match the group break.
    When the following "mod_glossary > entries" exist:
      | glossary  | user     | concept              | definition          | approved |
      | glossary1 | student1 | just a test concept  | Concept definition  | 1        |
    And I am on the "Test glossary name" "glossary activity" page logged in as student1
    And I press "Export entries"
    And "Opens in new window" "icon" should exist
    And I click on "Printer-friendly version" "link"
    And I switch to a second window
    Then I should see "just a test concept"
    And the page title should contain "Printer-friendly version | Test glossary name"
    And "Test glossary name" "heading" should exist
    And "J" "heading" should exist
    And "just a test concept" "heading" should exist
    And the page should meet accessibility standards with "best-practice" extra tests

    Examples:
      | format            |
      | continuous        |
      | dictionary        |
      | encyclopedia      |
      | entrylist         |
      | faq               |
      | fullwithauthor    |
      | fullwithoutauthor |

  @javascript @accessibility
  Scenario: Printer-friendly glossary view without group breaks
    Given the following "activity" exists:
      | course         | C1                        |
      | activity       | glossary                  |
      | name           | Test glossary name        |
      | idnumber       | glossary1                 |
      | allowprintview | 1                         |
      | displayformat  | dictionary                |
    And the following "mod_glossary > entries" exist:
      | glossary  | user     | concept             | definition         | approved |
      | glossary1 | student1 | just a test concept | Concept definition | 1        |
    And I log in as "admin"
    And I navigate to "Plugins > Activity modules > Glossary" in site administration
    And I click on "Edit" "link" in the "Simple, dictionary style" "table_row"
    And I set the field "Include group breaks" to "No"
    And I press "Save changes"
    And I am on the "Test glossary name" "glossary activity" page logged in as student1
    And I press "Export entries"
    When I click on "Printer-friendly version" "link"
    And I switch to a second window
    Then "just a test concept" "heading" should exist
    And "J" "heading" should not exist
    And the page should meet accessibility standards with "best-practice" extra tests

  @javascript
  Scenario: Printer-friendly glossary view disabled
    Given the following "activity" exists:
      | course         | C1                        |
      | activity       | glossary                  |
      | name           | Test glossary name        |
      | intro          | Test glossary description |
      | allowprintview | 0                         |
    And I am on the "Test glossary name" "glossary activity" page logged in as student1
    When I add a glossary entry with the following data:
      | Concept | Just a test concept |
      | Definition | Concept definition |
    And "//select[contains(concat(' ', normalize-space(@class), ' '), ' urlselect ')]" "xpath_element" should not exist
