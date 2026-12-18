# Test plan and report evidence

Record actual results from the local application; do not mark tests passed before executing them. Use fictional demo data. The student has already demonstrated database creation, routine creation, a successful SQL sale (98 to 96 stock; 3 to 4 total sales), and reported that the negative inventory update produced an error. Capture screenshots and verify the remaining tests.

| Test | Input | Expected result | Actual result / screenshot |
| --- | --- | --- | --- |
| Add patient | Add User: patient_demo1, demo1@example.test, patient | New user ID and success banner | Record after test |
| Duplicate user | Add User: patient_demo1 again | Username already exists | Record after test |
| Add prescription | patient_demo1, medication 1, quantity 5, fictional instructions | New prescription ID, no inventory change | Record after test |
| Invalid patient | nonexistent_patient, medication 1, quantity 5 | Patient username not found | Record after test |
| Invalid medication | patient_demo1, medication 99999, quantity 5 | Medication ID not found | Record after test |
| All prescriptions | Prescriptions menu | All current rows, including newly created prescription | Record after test |
| Patient history | ID returned by Add User | Only that patient's prescriptions newest first | Record after test |
| Inventory | Inventory menu | MedicationInventoryView rows | Record after test |
| Low stock | Threshold 10 | ExampleMed C (8 units if not altered) | Record after test |
| Successful sale | Process Sale: prescription 1, quantity 2 | One new sale, 2 fewer units, price 10.50 | Record before/after SQL counts and application result |
| Failed sale | Process Sale: prescription 1, quantity 999 | Insufficient inventory; neither table changes | Record before/after SQL counts and application error |
| Invalid inventory | UPDATE Inventory SET quantityAvailable = -1 WHERE medicationId = 1; | Error; stock remains unchanged | Record exact error |
| User procedure | CALL AddOrUpdateUser(NULL, 'patient_casey', 'casey@example.test', 'patient'); | New row (use a new username if already created) | Record SQL call and resulting row |
| Views | SELECT * FROM MedicationInventoryView; SELECT * FROM PatientPrescriptionSummaryView; | Correct joined rows | Record both result sets |

## Database verification query

```sql
SELECT quantityAvailable, (SELECT COUNT(*) FROM Sales) AS totalSales
FROM Inventory WHERE medicationId = 1;
```

Run this before and after the successful and unsuccessful application sales to verify the changes.

## Final PDF report outline

1. Project overview and fictional data.
2. ER diagram and schema/constraints (see README diagram).
3. Explain the six database methods and five completed routes.
4. Explain ProcessSale transaction, row locks, pricing, AddOrUpdateUser, both views and the trigger.
5. Include actual screenshots of the running application, database tables, views, routines and tests.
6. Fill the table above with actual results and evidence.
7. Challenges, including the port conflict and MariaDB system table upgrade; conclusion.
8. Verify the PDF opens, add it to the GitHub repository and prepare to demonstrate the application live.

This is a test plan, not the final PDF report. Do not submit it as a substitute for the report.
