from flask import Flask, request, jsonify, render_template, send_from_directory
from flask_sqlalchemy import SQLAlchemy
from flask_cors import CORS
from werkzeug.utils import secure_filename
from datetime import datetime
import os

app = Flask(__name__)
app.config['SECRET_KEY'] = 'votre_cle_secrete_ici'
app.config['SQLALCHEMY_DATABASE_URI'] = 'sqlite:///label_music.db'
app.config['SQLALCHEMY_TRACK_MODIFICATIONS'] = False
app.config['UPLOAD_FOLDER'] = 'uploads'
app.config['MAX_CONTENT_LENGTH'] = 16 * 1024 * 1024

# Extensions
db = SQLAlchemy(app)
CORS(app)

# Modèles de données
class Artiste(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    nom = db.Column(db.String(100), nullable=False)
    genre = db.Column(db.String(50))
    description = db.Column(db.Text)
    biographie = db.Column(db.Text)
    image_url = db.Column(db.String(200))
    instagram = db.Column(db.String(100))
    twitter = db.Column(db.String(100))
    youtube = db.Column(db.String(100))
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)

class Equipe(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    nom = db.Column(db.String(100), nullable=False)
    role = db.Column(db.String(100), nullable=False)
    description = db.Column(db.Text)
    email = db.Column(db.String(100))
    telephone = db.Column(db.String(20))
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)

class Actualite(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    titre = db.Column(db.String(200), nullable=False)
    contenu = db.Column(db.Text, nullable=False)
    categorie = db.Column(db.String(50))
    image_url = db.Column(db.String(200))
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)

class Programme(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    titre = db.Column(db.String(200), nullable=False)
    description = db.Column(db.Text, nullable=False)
    date_evenement = db.Column(db.DateTime)
    lieu = db.Column(db.String(200))
    affiche_url = db.Column(db.String(200))
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)

class Nomination(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    artiste_nom = db.Column(db.String(100), nullable=False)
    categorie = db.Column(db.String(100), nullable=False)
    description = db.Column(db.Text)
    lien_vote = db.Column(db.String(200))
    date_creation = db.Column(db.DateTime, default=datetime.utcnow)

class Vote(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    nomination_id = db.Column(db.Integer, db.ForeignKey('nomination.id'), nullable=False)
    email = db.Column(db.String(100), nullable=False)
    date_vote = db.Column(db.DateTime, default=datetime.utcnow)

# Créer les tables
with app.app_context():
    db.create_all()

# Routes principales
@app.route('/')
def index():
    return render_template('index.html')

@app.route('/api/artistes', methods=['GET'])
def get_artistes():
    artistes = Artiste.query.all()
    return jsonify([{
        'id': a.id,
        'nom': a.nom,
        'genre': a.genre,
        'description': a.description,
        'biographie': a.biographie,
        'image_url': a.image_url,
        'instagram': a.instagram,
        'twitter': a.twitter,
        'youtube': a.youtube
    } for a in artistes])

@app.route('/api/equipes', methods=['GET'])
def get_equipes():
    equipes = Equipe.query.all()
    return jsonify([{
        'id': e.id,
        'nom': e.nom,
        'role': e.role,
        'description': e.description,
        'email': e.email,
        'telephone': e.telephone
    } for e in equipes])

@app.route('/api/actualites', methods=['GET'])
def get_actualites():
    actualites = Actualite.query.all()
    return jsonify([{
        'id': a.id,
        'titre': a.titre,
        'contenu': a.contenu,
        'categorie': a.categorie,
        'image_url': a.image_url,
        'date_creation': a.date_creation.isoformat()
    } for a in actualites])

@app.route('/api/programmes', methods=['GET'])
def get_programmes():
    programmes = Programme.query.all()
    return jsonify([{
        'id': p.id,
        'titre': p.titre,
        'description': p.description,
        'date_evenement': p.date_evenement.isoformat() if p.date_evenement else None,
        'lieu': p.lieu,
        'affiche_url': p.affiche_url
    } for p in programmes])

@app.route('/api/nominations', methods=['GET'])
def get_nominations():
    nominations = Nomination.query.all()
    return jsonify([{
        'id': n.id,
        'artiste_nom': n.artiste_nom,
        'categorie': n.categorie,
        'description': n.description,
        'lien_vote': n.lien_vote
    } for n in nominations])

@app.route('/api/contact', methods=['POST'])
def contact():
    try:
        data = request.get_json()
        # Ici vous pouvez ajouter l'envoi d'email
        return jsonify({'message': 'Message envoyé avec succès!'}), 200
    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/api/inscription', methods=['POST'])
def inscription():
    try:
        data = request.get_json()
        # Ici vous pouvez ajouter la logique d'inscription
        return jsonify({'message': 'Inscription réussie!'}), 200
    except Exception as e:
        return jsonify({'error': str(e)}), 500

@app.route('/api/vote', methods=['POST'])
def vote():
    try:
        data = request.get_json()
        nomination_id = data.get('nomination_id')
        email = data.get('email')
        
        # Vérifier si l'email a déjà voté
        existing_vote = Vote.query.filter_by(
            nomination_id=nomination_id, 
            email=email
        ).first()
        
        if existing_vote:
            return jsonify({'error': 'Vous avez déjà voté pour cette nomination'}), 400
        
        # Créer le vote
        vote = Vote(nomination_id=nomination_id, email=email)
        db.session.add(vote)
        db.session.commit()
        
        return jsonify({'message': 'Vote enregistré avec succès!'}), 200
    except Exception as e:
        return jsonify({'error': str(e)}), 500

# Servir les fichiers statiques
@app.route('/static/<path:filename>')
def static_files(filename):
    return send_from_directory('static', filename)

if __name__ == '__main__':
    print("🎵 Démarrage du serveur du label de musique...")
    print("📍 Serveur disponible sur: http://localhost:5000")
    app.run(host='0.0.0.0', port=5000, debug=True)
