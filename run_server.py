#!/usr/bin/env python3
"""
Script pour démarrer le serveur Flask du site de label de musique
"""

import sys
import os

# Ajouter le répertoire courant au chemin Python
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

try:
    from app import app, create_tables
    
    if __name__ == '__main__':
        print("🎵 Démarrage du serveur du label de musique...")
        print("📍 Serveur disponible sur: http://localhost:5000")
        print("🚀 Appuyez sur Ctrl+C pour arrêter le serveur")
        print("=" * 50)
        
        # Initialiser la base de données et les données fictives
        with app.app_context():
            create_tables()
        
        app.run(
            host='0.0.0.0',
            port=5000,
            debug=True,
            use_reloader=False
        )
        
except ImportError as e:
    print(f"❌ Erreur d'import: {e}")
    print("Vérifiez que toutes les dépendances sont installées:")
    print("pip install flask flask-sqlalchemy flask-cors flask-mail python-dotenv werkzeug")
    sys.exit(1)
except Exception as e:
    print(f"❌ Erreur lors du démarrage: {e}")
    sys.exit(1)
