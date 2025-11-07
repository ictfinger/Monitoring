from flask import Flask, jsonify, render_template
import requests
import json

app = Flask(__name__)

with open('config.json') as f:
    config = json.load(f)
websites_to_monitor = config['websites']

@app.route('/')
def index():
    return render_template('index.html')

@app.route('/status')
def get_status():
    status_results = []
    for url in websites_to_monitor:
        try:
            response = requests.get(url, timeout=5)
            if response.status_code == 200:
                status_results.append({"url": url, "status": "Up"})
            else:
                status_results.append({"url": url, "status": "Down"})
        except requests.ConnectionError:
            status_results.append({"url": url, "status": "Down"})
    return jsonify(status_results)

if __name__ == '__main__':
    app.run(debug=True)
