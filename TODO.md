# Suggested Members Feature Implementation

## Completed Tasks
- [x] Create migration to add 'church' and 'location' columns to members table
- [x] Create migration for suggested_members table with: name, phone, church, location, status (suggested/confirmed), added_by (leader), confirmed_by (top-leader)
- [x] Update Member model fillable to include church and location
- [x] Create SuggestedMember model
- [x] Create SuggestedMemberController with methods: create/store (for leaders), index/confirm (for top-leaders)
- [x] Add routes for suggested members with proper middleware
- [x] Create views: create form for leaders, index/confirm for top-leaders
- [x] Update leader dashboard to include link to add suggested member
- [x] Update top-leader dashboard to show pending suggested members count and link to manage them
- [x] Run php artisan migrate

## Testing & Verification
- [x] Test adding suggested members as leader
- [x] Test confirming as top-leader
- [x] Verify users cannot access suggested members routes
