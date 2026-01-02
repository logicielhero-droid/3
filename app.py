from flask import Flask, request, jsonify, render_template, send_from_directory
from flask_sqlalchemy import SQLAlchemy
from flask_cors import CORS
from flask_mail import Mail, Message
from werkzeug.utils import secure_filename
from datetime import datetime
import os
from dotenv import load_dotenv

load_dotenv()

app = Flask(__name__)
app.config['SECRET_KEY'] = os.getenv('SECRET_KEY', 'votre_cle_secrete_ici')
app.config['SQLALCHEMY_DATABASE_URI'] = 'sqlite:///label_music.db'
app.config['SQLALCHEMY_TRACK_MODIFICATIONS'] = False
app.config['UPLOAD_FOLDER'] = 'uploads'
app.config['MAX_CONTENT_LENGTH'] = 16 * 1024 * 1024  # 16MB max file size

# Configuration email (à adapter avec vos vrais paramètres)
app.config['MAIL_SERVER'] = 'smtp.gmail.com'
app.config['MAIL_PORT'] = 587
app.config['MAIL_USE_TLS'] = True
app.config['MAIL_USERNAME'] = os.getenv('MAIL_USERNAME', 'votre_email@gmail.com')
app.config['MAIL_PASSWORD'] = os.getenv('MAIL_PASSWORD', 'votre_mot_de_passe')
app.config['MAIL_DEFAULT_SENDER'] = os.getenv('MAIL_DEFAULT_SENDER', 'votre_email@gmail.com')

# Extensions
db = SQLAlchemy(app)
CORS(app)
mail = Mail(app)

# Créer le dossier d'upload s'il n'existe pas
os.makedirs(app.config['UPLOAD_FOLDER'], exist_ok=True)
os.makedirs(os.path.join(app.config['UPLOAD_FOLDER'], 'artistes'), exist_ok=True)
os.makedirs(os.path.join(app.config['UPLOAD_FOLDER'], 'programmes'), exist_ok=True)
os.makedirs(os.path.join(app.config['UPLOAD_FOLDER'], 'actualites'), exist_ok=True)

# Modèles de base de données
class Artiste(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    nom = db.Column(db.String(100), nullable=False)
    genre = db.Column(db.String(50), nullable=False)
    description = db.Column(db.Text, nullable=False)
    biographie = db.Column(db.Text)
    instagram = db.Column(db.String(100))
    twitter = db.Column(db.String(100))
    youtube = db.Column(db.String(100))
    image_url = db.Column(db.String(200))
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'nom': self.nom,
            'genre': self.genre,
            'description': self.description,
            'biographie': self.biographie,
            'instagram': self.instagram,
            'twitter': self.twitter,
            'youtube': self.youtube,
            'image_url': self.image_url,
            'date_creation': self.date_creation.isoformat() if self.date_creation else None
        }

class Equipe(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    nom = db.Column(db.String(100), nullable=False)
    role = db.Column(db.String(50), nullable=False)  # Manager, Directeur Artistique, etc.
    description = db.Column(db.Text)
    email = db.Column(db.String(100))
    telephone = db.Column(db.String(20))
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'nom': self.nom,
            'role': self.role,
            'description': self.description,
            'email': self.email,
            'telephone': self.telephone,
            'date_creation': self.date_creation.isoformat() if self.date_creation else None
        }

class Actualite(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    titre = db.Column(db.String(200), nullable=False)
    contenu = db.Column(db.Text, nullable=False)
    image_url = db.Column(db.String(200))
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'titre': self.titre,
            'contenu': self.contenu,
            'image_url': self.image_url,
            'date_creation': self.date_creation.isoformat() if self.date_creation else None
        }

class Programme(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    titre = db.Column(db.String(200), nullable=False)
    description = db.Column(db.Text, nullable=False)
    date_evenement = db.Column(db.DateTime, nullable=False)
    lieu = db.Column(db.String(200))
    affiche_url = db.Column(db.String(200))
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)
    
    def to_dict(self):
        return {
            'id': self.id,
            'titre': self.titre,
            'description': self.description,
            'date_evenement': self.date_evenement.isoformat() if self.date_evenement else None,
            'lieu': self.lieu,
            'affiche_url': self.affiche_url,
            'date_creation': self.date_creation.isoformat() if self.date_creation else None
        }

class Nomination(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    artiste_id = db.Column(db.Integer, db.ForeignKey('artiste.id'), nullable=False)
    categorie = db.Column(db.String(100), nullable=False)
    lien_vote = db.Column(db.String(300))
    description = db.Column(db.Text)
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)
    
    artiste = db.relationship('Artiste', backref='nominations')
    
    def to_dict(self):
        return {
            'id': self.id,
            'artiste_id': self.artiste_id,
            'artiste_nom': self.artiste.nom if self.artiste else None,
            'categorie': self.categorie,
            'lien_vote': self.lien_vote,
            'description': self.description,
            'date_creation': self.date_creation.isoformat() if self.date_creation else None
        }

class Vote(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    nomination_id = db.Column(db.Integer, db.ForeignKey('nomination.id'), nullable=False)
    email = db.Column(db.String(100), nullable=False)
    date_vote = db.Column(db.DateTime, default=datetime.utcnow)
    
    nomination = db.relationship('Nomination', backref='votes')
    
    def to_dict(self):
        return {
            'id': self.id,
            'nomination_id': self.nomination_id,
            'email': self.email,
            'date_vote': self.date_vote.isoformat() if self.date_vote else None
        }

class Contact(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    nom = db.Column(db.String(100), nullable=False)
    prenom = db.Column(db.String(100), nullable=False)
    email = db.Column(db.String(100), nullable=False)
    telephone = db.Column(db.String(20), nullable=False)
    message = db.Column(db.Text, nullable=False)
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)
    traite = db.Column(db.Boolean, default=False)
    
    def to_dict(self):
        return {
            'id': self.id,
            'nom': self.nom,
            'prenom': self.prenom,
            'email': self.email,
            'telephone': self.telephone,
            'message': self.message,
            'date_creation': self.date_creation.isoformat() if self.date_creation else None,
            'traite': self.traite
        }

class Inscription(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    nom_artiste = db.Column(db.String(100), nullable=False)
    email = db.Column(db.String(100), nullable=False)
    date_inscription = db.Column(db.DateTime, default=datetime.utcnow)
    approuve = db.Column(db.Boolean, default=False)
    
    def to_dict(self):
        return {
            'id': self.id,
            'nom_artiste': self.nom_artiste,
            'email': self.email,
            'date_inscription': self.date_inscription.isoformat() if self.date_inscription else None,
            'approuve': self.approuve
        }

# Routes API
@app.route('/')
def index():
    return render_template('index.html')

@app.route('/api/artistes', methods=['GET'])
def get_artistes():
    artistes = Artiste.query.all()
    return jsonify([artiste.to_dict() for artiste in artistes])

@app.route('/api/artistes', methods=['POST'])
def create_artiste():
    data = request.get_json()
    
    if not data or not data.get('nom') or not data.get('genre'):
        return jsonify({'error': 'Nom et genre sont requis'}), 400
    
    artiste = Artiste(
        nom=data['nom'],
        genre=data['genre'],
        description=data.get('description', ''),
        biographie=data.get('biographie', ''),
        instagram=data.get('instagram', ''),
        twitter=data.get('twitter', ''),
        youtube=data.get('youtube', ''),
        image_url=data.get('image_url', '')
    )
    
    db.session.add(artiste)
    db.session.commit()
    
    return jsonify(artiste.to_dict()), 201

@app.route('/api/equipes', methods=['GET'])
def get_equipes():
    equipes = Equipe.query.all()
    return jsonify([equipe.to_dict() for equipe in equipes])

@app.route('/api/equipes', methods=['POST'])
def create_equipe():
    data = request.get_json()
    
    if not data or not data.get('nom') or not data.get('role'):
        return jsonify({'error': 'Nom et rôle sont requis'}), 400
    
    equipe = Equipe(
        nom=data['nom'],
        role=data['role'],
        description=data.get('description', ''),
        email=data.get('email', ''),
        telephone=data.get('telephone', '')
    )
    
    db.session.add(equipe)
    db.session.commit()
    
    return jsonify(equipe.to_dict()), 201

@app.route('/api/actualites', methods=['GET'])
def get_actualites():
    actualites = Actualite.query.order_by(Actualite.date_creation.desc()).all()
    return jsonify([actualite.to_dict() for actualite in actualites])

@app.route('/api/actualites', methods=['POST'])
def create_actualite():
    data = request.get_json()
    
    if not data or not data.get('titre') or not data.get('contenu'):
        return jsonify({'error': 'Titre et contenu sont requis'}), 400
    
    actualite = Actualite(
        titre=data['titre'],
        contenu=data['contenu'],
        image_url=data.get('image_url', '')
    )
    
    db.session.add(actualite)
    db.session.commit()
    
    return jsonify(actualite.to_dict()), 201

@app.route('/api/programmes', methods=['GET'])
def get_programmes():
    programmes = Programme.query.order_by(Programme.date_evenement.desc()).all()
    return jsonify([programme.to_dict() for programme in programmes])

@app.route('/api/programmes', methods=['POST'])
def create_programme():
    data = request.get_json()
    
    if not data or not data.get('titre') or not data.get('date_evenement'):
        return jsonify({'error': 'Titre et date de l\'événement sont requis'}), 400
    
    try:
        date_evenement = datetime.fromisoformat(data['date_evenement'].replace('Z', '+00:00'))
    except:
        return jsonify({'error': 'Format de date invalide'}), 400
    
    programme = Programme(
        titre=data['titre'],
        description=data.get('description', ''),
        date_evenement=date_evenement,
        lieu=data.get('lieu', ''),
        affiche_url=data.get('affiche_url', '')
    )
    
    db.session.add(programme)
    db.session.commit()
    
    return jsonify(programme.to_dict()), 201

@app.route('/api/nominations', methods=['GET'])
def get_nominations():
    nominations = Nomination.query.all()
    return jsonify([nomination.to_dict() for nomination in nominations])

@app.route('/api/nominations', methods=['POST'])
def create_nomination():
    data = request.get_json()
    
    if not data or not data.get('artiste_id') or not data.get('categorie'):
        return jsonify({'error': 'Artiste ID et catégorie sont requis'}), 400
    
    nomination = Nomination(
        artiste_id=data['artiste_id'],
        categorie=data['categorie'],
        lien_vote=data.get('lien_vote', ''),
        description=data.get('description', '')
    )
    
    db.session.add(nomination)
    db.session.commit()
    
    return jsonify(nomination.to_dict()), 201

@app.route('/api/vote', methods=['POST'])
def vote():
    data = request.get_json()
    
    if not data or not data.get('nomination_id') or not data.get('email'):
        return jsonify({'error': 'Nomination ID et email sont requis'}), 400
    
    # Vérifier si l'email a déjà voté pour cette nomination
    existing_vote = Vote.query.filter_by(
        nomination_id=data['nomination_id'],
        email=data['email']
    ).first()
    
    if existing_vote:
        return jsonify({'error': 'Vous avez déjà voté pour cette nomination'}), 400
    
    vote = Vote(
        nomination_id=data['nomination_id'],
        email=data['email']
    )
    
    db.session.add(vote)
    db.session.commit()
    
    return jsonify({'message': 'Vote enregistré avec succès'}), 201

@app.route('/api/contact', methods=['POST'])
def contact():
    data = request.get_json()
    
    if not data or not all(key in data for key in ['nom', 'prenom', 'email', 'telephone', 'message']):
        return jsonify({'error': 'Tous les champs sont requis'}), 400
    
    contact = Contact(
        nom=data['nom'],
        prenom=data['prenom'],
        email=data['email'],
        telephone=data['telephone'],
        message=data['message']
    )
    
    db.session.add(contact)
    db.session.commit()
    
    # Envoyer un email de notification (optionnel)
    try:
        msg = Message(
            f'Nouveau message de contact de {data["nom"]} {data["prenom"]}',
            recipients=[app.config['MAIL_DEFAULT_SENDER']]
        )
        msg.body = f'''
        Nom: {data['nom']} {data['prenom']}
        Email: {data['email']}
        Téléphone: {data['telephone']}
        
        Message:
        {data['message']}
        '''
        mail.send(msg)
    except Exception as e:
        print(f"Erreur lors de l'envoi de l'email: {e}")
    
    return jsonify({'message': 'Message envoyé avec succès'}), 201

@app.route('/api/inscription', methods=['POST'])
def inscription():
    data = request.get_json()
    
    if not data or not data.get('nom_artiste') or not data.get('email'):
        return jsonify({'error': 'Nom d\'artiste et email sont requis'}), 400
    
    # Vérifier si l'artiste est déjà inscrit
    existing_inscription = Inscription.query.filter_by(email=data['email']).first()
    if existing_inscription:
        return jsonify({'error': 'Cet artiste est déjà inscrit'}), 400
    
    inscription = Inscription(
        nom_artiste=data['nom_artiste'],
        email=data['email']
    )
    
    db.session.add(inscription)
    db.session.commit()
    
    return jsonify({'message': 'Inscription réussie'}), 201

@app.route('/api/upload/<folder>', methods=['POST'])
def upload_file(folder):
    if folder not in ['artistes', 'programmes', 'actualites']:
        return jsonify({'error': 'Dossier non autorisé'}), 400
    
    if 'file' not in request.files:
        return jsonify({'error': 'Aucun fichier fourni'}), 400
    
    file = request.files['file']
    if file.filename == '':
        return jsonify({'error': 'Aucun fichier sélectionné'}), 400
    
    if file and allowed_file(file.filename):
        filename = secure_filename(file.filename)
        # Ajouter un timestamp pour éviter les doublons
        timestamp = datetime.now().strftime('%Y%m%d_%H%M%S')
        filename = f"{timestamp}_{filename}"
        
        file_path = os.path.join(app.config['UPLOAD_FOLDER'], folder, filename)
        file.save(file_path)
        
        return jsonify({
            'message': 'Fichier uploadé avec succès',
            'filename': filename,
            'url': f'/uploads/{folder}/{filename}'
        }), 201
    
    return jsonify({'error': 'Type de fichier non autorisé'}), 400

@app.route('/uploads/<folder>/<filename>')
def uploaded_file(folder, filename):
    return send_from_directory(os.path.join(app.config['UPLOAD_FOLDER'], folder), filename)

def allowed_file(filename):
    ALLOWED_EXTENSIONS = {'png', 'jpg', 'jpeg', 'gif', 'webp'}
    return '.' in filename and filename.rsplit('.', 1)[1].lower() in ALLOWED_EXTENSIONS

# Initialisation de la base de données
def create_tables():
    db.create_all()
    
    # Ajouter des données exemples si la base est vide
    if Artiste.query.count() == 0:
        # Artistes exemples
        artistes = [
            Artiste(
                nom='Alpha Music',
                genre='Hip-Hop',
                description='Artiste émergent dans le hip-hop',
                biographie='Alpha Music a commencé sa carrière en 2020...',
                instagram='@alphamusic',
                twitter='@alphamusic',
                youtube='alphamusic'
            ),
            Artiste(
                nom='Bella Voice',
                genre='R&B',
                description='Voix douce et mélodies captivantes',
                biographie='Bella Voice est connue pour sa voix unique...',
                instagram='@bellavoice',
                twitter='@bellavoice',
                youtube='bellavoice'
            )
        ]
        
        for artiste in artistes:
            db.session.add(artiste)
        
        # Équipe exemple
        equipes = [
            Equipe(
                nom='Jean Dupont',
                role='Manager',
                description='Manager du label avec 10 ans d\'expérience',
                email='jean@labelmusic.com',
                telephone='0123456789'
            ),
            Equipe(
                nom='Marie Martin',
                role='Directeur Artistique',
                description='Directrice artistique passionnée par la découverte de nouveaux talents',
                email='marie@labelmusic.com',
                telephone='0987654321'
            )
        ]
        
        for equipe in equipes:
            db.session.add(equipe)
        
        db.session.commit()

    # Ajouter des programmes exemples si la table est vide
    if Programme.query.count() == 0:
        programmes = [
            Programme(
                titre='Festival d\'Été 2024',
                description='Le plus grand festival de musique de l\'année avec tous nos artistes.',
                date_evenement=datetime(2024, 7, 15, 18, 0),
                lieu='Parc des Princes, Paris',
                affiche_url='https://images.unsplash.com/photo-1533174072545-e8d4aa97d848?w=800&auto=format&fit=crop&q=60'
            ),
            Programme(
                titre='Soirée Jazz & Soul',
                description='Une soirée intime pour découvrir les nouvelles voix du jazz.',
                date_evenement=datetime(2024, 5, 20, 20, 0),
                lieu='Le Caveau de la Huchette, Paris',
                affiche_url='https://images.unsplash.com/photo-1514525253440-b393452e8d26?w=800&auto=format&fit=crop&q=60'
            )
        ]
        for prog in programmes:
            db.session.add(prog)
        db.session.commit()

    # Ajouter des nominations exemples si la table est vide
    if Nomination.query.count() == 0:
        # On récupère le premier artiste pour l'associer aux nominations
        artiste = Artiste.query.first()
        if artiste:
            nominations = [
                Nomination(
                    artiste_id=artiste.id,
                    categorie='Révélation de l\'année',
                    description='Nominé pour son premier album exceptionnel.',
                    lien_vote='#'
                ),
                Nomination(
                    artiste_id=artiste.id,
                    categorie='Meilleur Clip Vidéo',
                    description='Pour la réalisation artistique unique du clip "Nuit Blanche".',
                    lien_vote='#'
                )
            ]
            for nom in nominations:
                db.session.add(nom)
            db.session.commit()

if __name__ == '__main__':
    with app.app_context():
        create_tables()
    app.run(debug=True, host='0.0.0.0', port=5000)
