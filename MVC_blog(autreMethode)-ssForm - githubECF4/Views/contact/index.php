<?php $title = "Mon portfolio - Contact" ?>

<h2>Contact</h2>
/** alert message enovyé ou remplir champs**/
<?php if (isset($message) && $message === 'success'): ?>
    <div class="alert alert-success">Message envoyé !</div>
<?php elseif (isset($message) && $message === 'error'): ?>
    <div class="alert alert-danger">Veuillez remplir tous les champs.</div>
<?php endif; ?>

<form action="index.php?controller=contact&action=send" method="POST">
    <div class="mb-3">
        <label for="name" class="form-label">Nom</label>
        <input type="text" class="form-control" id="name" name="name" required>
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    
    <div class="mb-3">
        <label for="message" class="form-label">Message</label>
        <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
    </div>
    
    <button type="submit" class="btn btn-primary">Envoyer</button>
</form>
