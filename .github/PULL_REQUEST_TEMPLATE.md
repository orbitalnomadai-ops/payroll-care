## Change summary

- [ ] The change has a clear purpose and scope.
- [ ] No credentials, personal data, database dumps, or private keys are included.
- [ ] Database changes have a reviewed migration and rollback/backup plan.
- [ ] Authorization is checked on the server, not only in the interface.
- [ ] State-changing web requests validate CSRF tokens and use POST.
- [ ] SQL uses prepared statements for user-controlled values.
- [ ] Output is context-appropriately encoded.
- [ ] Automated tests and lint checks pass.
- [ ] Documentation and known limitations are updated.

## Test evidence

Describe the tests run and their results. Do not claim a database or production test unless it was actually performed.
