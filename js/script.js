$(function() {
    let guestTable; 

    //créer une facture
    $('#create').on('click', function(e) {
        let formOrder = $('#formOrder')
        if (formOrder[0].checkValidity()) {
            e.preventDefault();
            $.ajax({
                url: 'process.php', 
                type: 'post', 
                data: formOrder.serialize() + '&action=create',
                success: function(response) {
                    $('#createModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                    })
                    formOrder[0].reset();
                    guestTable.ajax.reload(null, false);
                }
            })
        }
    })

   //récupère les factures
   function getGuests() {
    guestTable = $('#orderTable').DataTable({
        scrollX: true, // 🔑 Changé à 'true' pour gérer le scroll horizontal
        autoWidth: true,
        responsive: false,            
        destroy: true,
        ajax: {
            url: 'process.php',
            type: 'POST',
            data: { action: 'fetch' },
            dataSrc: 'data'
        },
        order: [0, 'desc'],
        
        // 🔑 1. dom: Retirez 'B' pour ne pas placer les boutons dans le layout par défaut
        dom: 'lfrtip', 
        
        // 🔑 2. Définir le bouton "Collection" qui ouvre le menu déroulant
        buttons: [
            {
                extend: 'collection',
                text: '<i class="fas fa-table"></i> Exporter', // Texte affiché sur le bouton principal
                className: 'btn btn-success btn-sm', // Classes Bootstrap pour styliser le bouton principal
                buttons: [
                    // Exportation CSV
                    { 
                        extend: 'csvHtml5',
                        title: 'Liste des Factures'
                    },
                    // Exportation Excel
                    { 
                        extend: 'excelHtml5',
                        title: 'Liste des Factures'
                    },
                    // Exportation PDF
                    { 
                        extend: 'pdfHtml5',
                        title: 'Liste des Factures',
                        orientation: 'landscape',
                        pageSize: 'A4'
                    },
                    // Bouton Imprimer
                    'print'
                ]
            }
        ],
        
        // 🔑 3. Déplacer les boutons vers le conteneur HTML (#export-buttons)
        initComplete: function () {
            this.api().buttons().container().appendTo('#export-buttons');
        },
        
        columns: [
            { data: 'name' },
            { data: 'firstname' },
            { data: 'province' },
            { data: 'region' },
            { data: 'district' },
            { data: 'fokontany' },
            { data: 'place' },
            { data: 'tel' },
            { data: 'total' },
            { data: 'cotisation' },
            { data: 'other' },
            { data: 'remark' },
            {
                data: 'id',
                orderable: false, // Ajouté pour empêcher le tri sur la colonne Action
                render: function(id) {
                    return `
                        <a href="#" class="text-primary text-md me-2 editBtn" data-id="${id}"><i class="fas fa-edit" data-id="2" data-bs-toggle="modal" data-bs-target="#updateModal"></i></a>
                        <a href="#" class="text-danger text-md me-2 deleteBtn" data-id="${id}"><i class="fas fa-trash-alt" data-id="2"></i></a>
                    `;
                }
            }
        ],
        
    });
}

      getGuests(); // appel unique

      setTimeout(function() {
        // La méthode .columns.adjust() force DataTables à recalculer la largeur.
        if (guestTable) { // Vérifie que l'instance existe
            guestTable.columns.adjust(); 
        }
    }, 50); // Un petit délai (50ms) suffit généralement
    // ..
      

    // Modifier une facture
    $('body').on('click', '.editBtn', function(e){
        e.preventDefault();
        const id = this.dataset.id;

        $.ajax({
            url: 'process.php',
            type: 'POST',
            data: { workingId: id },
            dataType: 'json', // très important : le serveur renvoie du JSON
            success: function(response){
                console.log(response); // vérifie les données reçues

                // Remplir le modal avec les valeurs actuelles
                $('#editId').val(response.id);
                $('#editName').val(response.name);
                $('#editFirstname').val(response.firstname);
                $('#editTel').val(response.tel);
                $('#editProvince').val(response.province);
                $('#editRegion').val(response.region);
                $('#editDistrict').val(response.district);
                $('#editFokontany').val(response.fokontany);
                $('#editPlace').val(response.place);
                $('#editTotal').val(response.total);
                $('#editCotisation').val(response.cotisation);
                $('#editOther').val(response.other);
                $('#editRemark').val(response.remark);

                // Ouvre le modal
                $('#updateModal').modal('show');
            },
            error: function(xhr, status, error){
                console.error("Erreur AJAX: ", error);
                console.log(xhr.responseText);
            }
        });
    });

    $('#formUpdateOrder').on('submit', function(e){
        e.preventDefault(); // empêche le rechargement de la page
    
        $.ajax({
            url: 'process.php',
            type: 'POST',
            data: $(this).serialize() + '&action=update', // envoie tous les champs + action
            success: function(response){
                $('#updateModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                    })
    
                // Recharge le DataTable sans perdre la pagination
                guestTable.ajax.reload(null, false);
            },
            error: function(xhr, status, error){
                console.error("Erreur AJAX : ", error);
                console.log(xhr.responseText);
            }
        });
    });
    
    // SUPPRESSION  :
    $('body').on('click', '.deleteBtn', function(e) {
        e.preventDefault();
        const id = this.dataset.id; // Récupère l'ID depuis data-id

        // Optionnel: Confirmation avec Swal
        Swal.fire({
            title: 'Êtes-vous sûr?',
            text: "Vous ne pourrez pas annuler cette action!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Oui, supprimer!',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'process.php',
                    type: 'POST',
                    data: { id: id, action: 'delete' }, // Envoie l'ID et l'action
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // 🚨 Recharge le DataTable après suppression
                            guestTable.ajax.reload(null, false); 
                            
                            Swal.fire(
                                'Supprimé!',
                                response.message,
                                'success'
                            );
                        } else {
                            Swal.fire('Erreur', response.message, 'error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("Erreur AJAX suppression:", error);
                        Swal.fire('Erreur', 'Erreur de communication avec le serveur.', 'error');
                    }
                });
            }
        });
    });
})