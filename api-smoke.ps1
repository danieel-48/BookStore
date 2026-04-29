$ErrorActionPreference = "Stop"
$base = "http://127.0.0.1:8000/api/v1"
$stamp = Get-Date -Format "yyyyMMddHHmmss"

$loginBody = @{ email = "admin@bookstore.test"; password = "admin123" } | ConvertTo-Json
$login = Invoke-RestMethod -Method Post -Uri "$base/auth/login" -ContentType "application/json" -Body $loginBody
$token = $login.data.token
$headers = @{ Authorization = "Bearer $token" }

$me = Invoke-RestMethod -Method Get -Uri "$base/auth/me" -Headers $headers

$userPayload = @{ name = "QA Employee $stamp"; email = "qa.employee.$stamp@bookstore.test"; password = "secret123"; role = "EMPLOYEE" } | ConvertTo-Json
$userCreated = Invoke-RestMethod -Method Post -Uri "$base/users" -Headers $headers -ContentType "application/json" -Body $userPayload
$userId = $userCreated.data.id
$userUpdatedPayload = @{ name = "QA Employee Updated $stamp"; email = "qa.employee.$stamp@bookstore.test"; role = "EMPLOYEE" } | ConvertTo-Json
$userUpdated = Invoke-RestMethod -Method Put -Uri "$base/users/$userId" -Headers $headers -ContentType "application/json" -Body $userUpdatedPayload
$usersList = Invoke-RestMethod -Method Get -Uri "$base/users" -Headers $headers

$clientPayload = @{ name = "QA Client $stamp"; email = "qa.client.$stamp@test.com"; phone = "555-0001" } | ConvertTo-Json
$clientCreated = Invoke-RestMethod -Method Post -Uri "$base/clients" -Headers $headers -ContentType "application/json" -Body $clientPayload
$clientId = $clientCreated.data.id
$clientUpdatedPayload = @{ name = "QA Client Updated $stamp"; email = "qa.client.$stamp@test.com"; phone = "555-0002" } | ConvertTo-Json
$clientUpdated = Invoke-RestMethod -Method Put -Uri "$base/clients/$clientId" -Headers $headers -ContentType "application/json" -Body $clientUpdatedPayload
$clientsList = Invoke-RestMethod -Method Get -Uri "$base/clients" -Headers $headers

$bookPayload = @{ title = "QA Book $stamp"; author = "Copilot"; category = "Testing"; price = 19.99; stock = 10 } | ConvertTo-Json
$bookCreated = Invoke-RestMethod -Method Post -Uri "$base/books" -Headers $headers -ContentType "application/json" -Body $bookPayload
$bookId = $bookCreated.data.id
$bookUpdatedPayload = @{ title = "QA Book Updated $stamp"; author = "Copilot"; category = "Testing"; price = 21.5; stock = 12 } | ConvertTo-Json
$bookUpdated = Invoke-RestMethod -Method Put -Uri "$base/books/$bookId" -Headers $headers -ContentType "application/json" -Body $bookUpdatedPayload
$booksList = Invoke-RestMethod -Method Get -Uri "$base/books" -Headers $headers

$salePayload = @{ client_id = $clientId; items = @(@{ book_id = $bookId; quantity = 2 }) } | ConvertTo-Json -Depth 5
$saleCreated = Invoke-RestMethod -Method Post -Uri "$base/sales" -Headers $headers -ContentType "application/json" -Body $salePayload
$saleId = $saleCreated.data.id
$saleDetail = Invoke-RestMethod -Method Get -Uri "$base/sales/$saleId" -Headers $headers
$salesList = Invoke-RestMethod -Method Get -Uri "$base/sales" -Headers $headers

$reportsGeneric = Invoke-RestMethod -Method Get -Uri "$base/reports/sales?period=daily&client_id=$clientId&book_id=$bookId" -Headers $headers
$reportsDaily = Invoke-RestMethod -Method Get -Uri "$base/reports/sales/daily?client_id=$clientId" -Headers $headers
$reportsMonthly = Invoke-RestMethod -Method Get -Uri "$base/reports/sales/monthly?client_id=$clientId" -Headers $headers
$reportsYearly = Invoke-RestMethod -Method Get -Uri "$base/reports/sales/yearly?client_id=$clientId" -Headers $headers

$clientDeleted = Invoke-RestMethod -Method Delete -Uri "$base/clients/$clientId" -Headers $headers
$userDeleted = Invoke-RestMethod -Method Delete -Uri "$base/users/$userId" -Headers $headers
$logout = Invoke-RestMethod -Method Post -Uri "$base/auth/logout" -Headers $headers

[ordered]@{
  auth_login = $login.success
  auth_me = $me.success
  users_create = $userCreated.success
  users_update = $userUpdated.success
  users_list = $usersList.success
  users_delete = $userDeleted.success
  clients_create = $clientCreated.success
  clients_update = $clientUpdated.success
  clients_list = $clientsList.success
  clients_delete = $clientDeleted.success
  books_create = $bookCreated.success
  books_update = $bookUpdated.success
  books_list = $booksList.success
  books_delete = "skipped (book linked to sale)"
  sales_create = $saleCreated.success
  sales_detail = $saleDetail.success
  sales_list = $salesList.success
  reports_generic = $reportsGeneric.success
  reports_daily = $reportsDaily.success
  reports_monthly = $reportsMonthly.success
  reports_yearly = $reportsYearly.success
  auth_logout = $logout.success
  created_ids = @{ user_id = $userId; client_id = $clientId; book_id = $bookId; sale_id = $saleId }
} | ConvertTo-Json -Depth 8
