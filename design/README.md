# Design and database rationale

- [Interface mockup](interface-mockup.png) shows the desktop dashboard and the mobile task form.
- [Chen-style ER diagram](er-diagram-chen.png) shows entities, attributes, underlined primary keys, and relationship diamonds. An [editable SVG](er-diagram-chen.svg) is included.
- [Entity overview](entity-relationship.png) summarizes the same relationships and cardinalities.
- [Relational schema](relational-schema.png) shows the MySQL tables and keys.

The task table reuses the original title, description, due date, creation date, and priority, status, impact, and effort relationships. Lookup tables keep reusable labels consistent across tasks. A category classifies a task for filtering and reporting. Category and tag names are unique so a user cannot create duplicate labels.

Tags form a many-to-many relationship. One task can have zero or more tags, and the same tag can appear on zero or more tasks. The junction table `task_tag` stores one pair of foreign keys per assignment. Its composite primary key prevents duplicate assignments. Deleting a task removes its assignments through the foreign key cascade and preserves the shared tags.

The database keeps task lookup references nullable to accommodate legacy rows. PHP requires a title, category, priority, and status for submitted tasks. Description, due date, impact, effort, and tags remain optional. The dashboard and reports use left joins or an unassigned group where appropriate, so legacy records remain visible.

The fresh seed preserves the original seven task records. Existing Done tasks map to Completed and existing Waiting tasks map to Pending. The In Progress and Cancelled options follow the assignment diagram. The migration preserves existing tasks and leaves categories and tags available for the user to assign.
