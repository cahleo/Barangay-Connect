<?php
session_start();
  if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
  <html>
  <head>
      <title>Barangay Feedback – Admin</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
      *{box-sizing:border-box;font-family:Arial}

body{margin:0;background:#f4f6f8}

header{
  background:#2c3e50;
  color:#fff;
  padding:15px;
  font-size:20px;
}

.wrapper{
  display:flex;
  height:calc(100vh - 55px);
}

.sidebar{
  width:220px;
  background:#34495e;
  color:#fff;
  padding-top:20px;
}

.sidebar a{
  display:block;
  padding:15px;
  color:#fff;
  text-decoration:none;
}

.sidebar a:hover,
.sidebar a.active{
  background:#2c3e50;
}

.content{
  flex:1;
  padding:20px;
  overflow:auto;
}

.cards{
  display:flex;
  gap:20px;
  margin-bottom:20px;
}

.card{
  background:#fff;
  padding:20px;
  border-radius:8px;
  flex:1;
  text-align:center;
}

.card.pending{color:#e67e22}
.card.done{color:#2ecc71}

.tables-container{
  display:flex;
  gap:20px;
  flex-wrap:wrap;
}

.table-side{
  flex:1 1 48%;
  background:#fff;
  padding:20px;
  border-radius:8px;
}

table{
  width:100%;
  border-collapse:collapse;
}

th,td{
  padding:10px;
  border-bottom:1px solid #ddd;
  text-align:left;
}

th{
  background:#2c3e50;
  color:#fff;
}

.btn{
  padding:5px 10px;
  border:none;
  border-radius:4px;
  cursor:pointer;
  color:#fff;
}

.view{background:#3498db}
.delete{background:#e74c3c}

select{padding:5px}

.badge.pending{color:#e67e22}
.badge.done{color:#2ecc71}
.badge.progress{color:#2980b9}

#modal{
  display:none;
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.6);
}

#modalBox{
  background:#fff;
  width:400px;
  margin:10% auto;
  padding:20px;
  border-radius:8px;
}

.log{
  background:#fff;
  padding:10px;
  border-bottom:1px solid #ddd;
  font-size:14px;
}
</style>

</head>

<body>
    <header>ADMIN PANEL</header>

      <div class="wrapper">

      <div class="sidebar">
          <a class="active" onclick="showPage('dashboard',this)">Dashboard</a>
          <a onclick="showPage('logs',this)">System Logs</a>
          <a href="logout.php">Logout</a>
</div>

      <div class="content">

      <div id="dashboardPage">

      <div class="cards">
          <div class="card">Total<br><b id="total">0</b></div>
          <div class="card pending">Pending<br><b id="pending">0</b></div>
          <div class="card done">Done<br><b id="done">0</b></div>
</div>

      <div class="tables-container">

      <div class="table-side">
          <h3>Concerns</h3>
          <input onkeyup="filter('concernBody',this.value)" placeholder="Search...">
      <table>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>View</th><th>Status</th><th>Delete</th></tr>
          <tbody id="concernBody"></tbody>
  </table>
</div>

      <div class="table-side">
          <h3>Suggestions</h3>
          <input onkeyup="filter('suggestionBody',this.value)" placeholder="Search...">
      <table>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>View</th><th>Status</th><th>Delete</th></tr>
          <tbody id="suggestionBody"></tbody>
  </table>
</div>

</div>
</div>

      <div id="logsPage" style="display:none">
          <h2>System Logs</h2>
      <div id="logsBox">
          <?php
            include 'db.php'; // only if not already included at top

            $q = $conn->query("SELECT * FROM barangay_logs ORDER BY id DESC LIMIT 100");
            while($row = $q->fetch_assoc()):
          ?>
            <div class="log">
              <b><?= htmlspecialchars($row['admin_username']) ?></b> —
              <?= htmlspecialchars($row['action']) ?><br>
          <small><?= $row['created_at'] ?></small>
        </div>
      <?php endwhile; ?>
 
</div>

</div>
</div>

      <div id="modal">
      <div id="modalBox">
          <h3>Feedback Message</h3>
          <p id="modalContent"></p>
          <button class="btn view" onclick="closeModal()">Close</button>
    </div>
</div>

</body>

<script>
      const modal=document.getElementById('modal');
      const modalContent=document.getElementById('modalContent');
      const total=document.getElementById('total');
      const pending=document.getElementById('pending');
      const done=document.getElementById('done');

function resetStats(){
 total.innerText=pending.innerText=done.innerText=0;
}

function fetchFeedback(type){
 fetch(`fetch_feedback.php?type=${type}`)
 .then(r=>r.json())
 .then(data=>{
   const tbody=document.getElementById(type+'Body');
   tbody.innerHTML='';

   data.forEach(r=>{
     total.innerText++;
     if(r.status==='Pending') pending.innerText++;
     if(r.status==='Resolved') done.innerText++;

     tbody.innerHTML+=`
     <tr>
       <td>${r.id}</td>
       <td>${r.name}</td>
       <td>${r.email}</td>
       <td>${r.phone}</td>
       <td><button class="btn view" onclick="openModal(\`${r.message}\`)">View</button></td>
       <td>
         <select onchange="updateStatus(${r.id},this.value)">
           <option ${r.status=='Pending'?'selected':''}>Pending</option>
           <option ${r.status=='In Progress'?'selected':''}>In Progress</option>
           <option ${r.status=='Resolved'?'selected':''}>Resolved</option>
         </select>
       </td>
       <td><button class="btn delete" onclick="del(${r.id})">Delete</button></td>
     </tr>`;
   });
 });
}

function updateStatus(id,val){
  fetch('update_status.php',{
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:`id=${id}&status=${val}`
  }).then(()=>location.reload());
}

function del(id){
  if(confirm('Delete record?')){
    fetch('delete.php',{
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:`id=${id}`
    }).then(()=>location.reload());
  }
}

function openModal(msg){
  modal.style.display='block';
  modalContent.innerText=msg;
}
function closeModal(){modal.style.display='none';}

function filter(id,val){
    val=val.toLowerCase();
    document.querySelectorAll('#'+id+' tr').forEach(r=>{
    r.style.display=r.innerText.toLowerCase().includes(val)?'':'none';
  });
}

function showPage(p,el){
    dashboardPage.style.display=p=='dashboard'?'block':'none';
    logsPage.style.display=p=='logs'?'block':'none';
    document.querySelectorAll('.sidebar a').forEach(a=>a.classList.remove('active'));
    el.classList.add('active');
}

resetStats();
fetchFeedback('concern');
fetchFeedback('suggestion');
</script>

</html>
