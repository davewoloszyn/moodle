@mod @mod_forum
Feature: The React discussion list is mounted on the forum page for the list forum types
  In order to build the new discussion list
  As a developer
  I need the React discussion list root to be mounted only for the list forum types

  Background:
    Given the following "users" exist:
      | username | firstname | lastname | email                |
      | teacher1 | Teacher   | 1        | teacher1@example.com |
    And the following "courses" exist:
      | fullname | shortname | category |
      | Course 1 | C1        | 0        |
    And the following "course enrolments" exist:
      | user     | course | role           |
      | teacher1 | C1     | editingteacher |
    And the following "activities" exist:
      | activity | name           | course | type     | idnumber |
      | forum    | General forum  | C1     | general  | forum1   |
      | forum    | Eachuser forum | C1     | eachuser | forum2   |
      | forum    | Q and A forum  | C1     | qanda    | forum3   |
      | forum    | News forum     | C1     | news     | forum4   |
      | forum    | Social forum   | C1     | social   | forum5   |
      | forum    | Single forum   | C1     | single   | forum6   |
      | forum    | Blog forum     | C1     | blog     | forum7   |

  @javascript
  Scenario Outline: The React discussion list root is mounted for the list forum types
    Given the following config values are set as admin:
      | forum_react_discussionlist | 1 |
    When I am on the "<forum>" "forum activity" page logged in as teacher1
    Then ".mod_forum-discussionlist" "css_element" should exist

    Examples:
      | forum          |
      | General forum  |
      | Eachuser forum |
      | Q and A forum  |
      | News forum     |

  Scenario Outline: The React discussion list root is not mounted for the other forum types
    Given the following config values are set as admin:
      | forum_react_discussionlist | 1 |
    When I am on the "<forum>" "forum activity" page logged in as teacher1
    Then "[data-react-component='@moodle/lms/mod_forum/discussionlist/DiscussionList']" "css_element" should not exist

    Examples:
      | forum        |
      | Social forum |
      | Single forum |
      | Blog forum   |

  Scenario: The legacy discussion list is used when the React discussion list flag is off
    When I am on the "General forum" "forum activity" page logged in as teacher1
    Then "[data-react-component='@moodle/lms/mod_forum/discussionlist/DiscussionList']" "css_element" should not exist
    And "[id^='discussion-list-']" "css_element" should exist
