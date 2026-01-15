<?php
include 'includes/header.php';
include 'classes/Account.php';
include 'classes/Customer.php';

$accounts = [
    new Account("101-001", "Savings Account", 14500),
    new Account("101-002", "Checking Account", -2800),
    new Account("101-003", "Payroll Account", 9200),
    new Account("101-004", "Investment Account", -1100)
];


$customer = new Customer("Kim", "Cyrus", $accounts);
?>

<h1><?php echo $customer->getFullName(); ?></h1>

<table>
  <tr>
    <th>Account Number</th>
    <th>Account Type</th>
    <th>Balance</th>
  </tr>

  <?php foreach ($customer->accounts as $account): ?>
    <tr>
      <td><?php echo $account->accountNumber; ?></td>
      <td><?php echo $account->accountType; ?></td>

      <?php if ($account->balance >= 0): ?>
        <td>
          ₱<?php echo number_format($account->balance, 2); ?>
        </td>
      <?php else: ?>
        <td class="overdrawn">
          ₱<?php echo number_format($account->balance, 2); ?>
        </td>
      <?php endif; ?>
    </tr>
  <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>
