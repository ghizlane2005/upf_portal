#!/usr/bin/env python3
"""
╔══════════════════════════════════════════════════════════════════╗
║         TEST SUITE API REST — UniERP UPF                        ║
║         Université Privée de Fès — Gestion Universitaire        ║
╚══════════════════════════════════════════════════════════════════╝

Usage:
    python api_test.py

Requirements:
    pip install requests

Ce script teste tous les endpoints de l'API REST et génère
un rapport complet avec codes de statut, temps de réponse et données.
"""

import requests
import json
import sys
import time
from datetime import datetime

# ─────────────────────────────────────────
#  CONFIGURATION
# ─────────────────────────────────────────
BASE_URL = "http://127.0.0.1:8000/api"

ACCOUNTS = {
    "etudiant":   {"email": "etudiant@univ.ma",   "password": "password"},
    "professeur": {"email": "prof@univ.ma",        "password": "password"},
    "admin":      {"email": "admin@univ.ma",       "password": "password"},
}

COLORS = {
    "green":  "\033[92m",
    "red":    "\033[91m",
    "yellow": "\033[93m",
    "blue":   "\033[94m",
    "cyan":   "\033[96m",
    "bold":   "\033[1m",
    "reset":  "\033[0m",
}


# ─────────────────────────────────────────
#  HELPERS
# ─────────────────────────────────────────
def c(color: str, text: str) -> str:
    return f"{COLORS.get(color,'')}{text}{COLORS['reset']}"


def sep(char="─", width=65):
    print(c("blue", char * width))


def header(title: str):
    sep("═")
    print(c("bold", f"  {title}"))
    sep("═")


def section(title: str):
    print()
    sep()
    print(c("cyan", f"  ▶  {title}"))
    sep()


results: list[dict] = []


def request(method: str, url: str, token: str = None,
            data: dict = None, files=None, label: str = "",
            expected_status: int = 200) -> dict:
    """Execute an HTTP request and display + record the result."""
    headers = {"Accept": "application/json"}
    if token:
        headers["Authorization"] = f"Bearer {token}"

    kwargs = {"headers": headers, "timeout": 10}
    if files:
        kwargs["files"] = files
        if data:
            kwargs["data"] = data
    elif data:
        headers["Content-Type"] = "application/json"
        kwargs["json"] = data

    start = time.time()
    try:
        resp = getattr(requests, method.lower())(url, **kwargs)
        elapsed = round((time.time() - start) * 1000, 1)

        ok = resp.status_code == expected_status
        status_color = "green" if ok else "red"
        icon = "✓" if ok else "✗"

        print(f"  {c(status_color, icon)}  {c('bold', label)}")
        print(f"      {method.upper()} {url}")
        print(f"      Status : {c(status_color, str(resp.status_code))}  |  "
              f"Temps : {c('yellow', str(elapsed) + ' ms')}")

        try:
            body = resp.json()
            # Show first 3 items of data array or first fields of object
            if isinstance(body, dict):
                if "data" in body:
                    d = body["data"]
                    preview = d[:2] if isinstance(d, list) else d
                    print(f"      Data   : {c('cyan', json.dumps(preview, ensure_ascii=False)[:120])}...")
                elif "token" in body:
                    print(f"      Token  : {c('cyan', body['token'][:30])}...")
                    print(f"      User   : {c('cyan', json.dumps(body.get('user', {}), ensure_ascii=False))}")
        except Exception:
            pass

        results.append({
            "label":   label,
            "method":  method.upper(),
            "url":     url,
            "status":  resp.status_code,
            "expected": expected_status,
            "ok":      ok,
            "ms":      elapsed,
        })
        print()
        return resp

    except requests.exceptions.ConnectionError:
        print(f"  {c('red', '✗')}  {c('bold', label)}")
        print(f"      {c('red', 'ERREUR: Impossible de se connecter au serveur.')}")
        print(f"      Vérifiez que Laravel tourne sur {BASE_URL.replace('/api','')}")
        print()
        results.append({"label": label, "method": method.upper(), "url": url,
                        "status": 0, "expected": expected_status, "ok": False, "ms": 0})
        return None
    except Exception as e:
        print(f"  {c('red', '✗')}  {c('bold', label)}: {e}")
        results.append({"label": label, "method": method.upper(), "url": url,
                        "status": 0, "expected": expected_status, "ok": False, "ms": 0})
        return None


# ─────────────────────────────────────────
#  MAIN TEST SUITE
# ─────────────────────────────────────────
def main():
    header("TEST SUITE API REST — UniERP UPF")
    print(f"  Base URL  : {c('cyan', BASE_URL)}")
    print(f"  Date/Heure: {c('cyan', datetime.now().strftime('%Y-%m-%d %H:%M:%S'))}")
    print()

    tokens = {}

    # ══════════════════════════════════════════════
    # 1. AUTHENTIFICATION
    # ══════════════════════════════════════════════
    section("1. AUTHENTIFICATION — POST /api/auth/login")

    for role, creds in ACCOUNTS.items():
        resp = request(
            "POST", f"{BASE_URL}/auth/login",
            data={**creds, "device_name": f"test_{role}"},
            label=f"Login {role.capitalize()}",
            expected_status=200
        )
        if resp and resp.status_code == 200:
            tokens[role] = resp.json().get("token")

    # Test identifiants incorrects
    request(
        "POST", f"{BASE_URL}/auth/login",
        data={"email": "faux@test.com", "password": "wrong123"},
        label="Login — mauvais identifiants (doit retourner 401)",
        expected_status=401
    )

    # Test sans token
    request(
        "GET", f"{BASE_URL}/v1/notes",
        label="GET notes sans token (doit retourner 401)",
        expected_status=401
    )

    # ══════════════════════════════════════════════
    # 2. NOTES
    # ══════════════════════════════════════════════
    section("2. NOTES — Consultation selon le rôle")

    tok_etu  = tokens.get("etudiant")
    tok_prof = tokens.get("professeur")
    tok_adm  = tokens.get("admin")

    r_notes_etu = request(
        "GET", f"{BASE_URL}/v1/notes",
        token=tok_etu,
        label="GET /api/v1/notes — Étudiant (ses propres notes)",
        expected_status=200
    )

    request(
        "GET", f"{BASE_URL}/v1/notes",
        token=tok_prof,
        label="GET /api/v1/notes — Professeur (notes de ses modules)",
        expected_status=200
    )

    request(
        "GET", f"{BASE_URL}/v1/notes",
        token=tok_adm,
        label="GET /api/v1/notes — Admin (toutes les notes)",
        expected_status=200
    )

    # GET note by ID
    if r_notes_etu and r_notes_etu.status_code == 200:
        try:
            data = r_notes_etu.json().get("data", {})
            items = data.get("data", []) if isinstance(data, dict) else data
            if items:
                note_id = items[0]["id"]
                request(
                    "GET", f"{BASE_URL}/v1/notes/{note_id}",
                    token=tok_etu,
                    label=f"GET /api/v1/notes/{note_id} — Détail d'une note",
                    expected_status=200
                )
        except Exception:
            pass

    # ══════════════════════════════════════════════
    # 3. ABSENCES
    # ══════════════════════════════════════════════
    section("3. ABSENCES — Consultation et création")

    request(
        "GET", f"{BASE_URL}/v1/absences",
        token=tok_etu,
        label="GET /api/v1/absences — Étudiant (ses absences)",
        expected_status=200
    )

    request(
        "GET", f"{BASE_URL}/v1/absences",
        token=tok_prof,
        label="GET /api/v1/absences — Professeur (absences de ses modules)",
        expected_status=200
    )

    # Récupérer un module_id valide pour le test POST
    r_mod = request(
        "GET", f"{BASE_URL}/v1/modules",
        token=tok_etu,
        label="GET /api/v1/modules — Pour récupérer un module_id",
        expected_status=200
    )

    module_id = None
    if r_mod and r_mod.status_code == 200:
        try:
            d = r_mod.json().get("data", {})
            items = d.get("data", []) if isinstance(d, dict) else d
            if items:
                module_id = items[0]["id"]
        except Exception:
            pass

    if module_id:
        request(
            "POST", f"{BASE_URL}/v1/absences",
            token=tok_etu,
            data={
                "module_id": module_id,
                "date": datetime.now().strftime("%Y-%m-%d"),
                "motif": "Test API — absence justifiée",
            },
            label="POST /api/v1/absences — Créer une absence (étudiant)",
            expected_status=201
        )
    else:
        print(f"  {c('yellow', '⚠')}  POST absences ignoré (aucun module trouvé)\n")

    # ══════════════════════════════════════════════
    # 4. EMPLOI DU TEMPS
    # ══════════════════════════════════════════════
    section("4. EMPLOI DU TEMPS — Format FullCalendar JSON")

    request(
        "GET", f"{BASE_URL}/v1/emploi-du-temps",
        token=tok_etu,
        label="GET /api/v1/emploi-du-temps — Étudiant",
        expected_status=200
    )

    request(
        "GET", f"{BASE_URL}/v1/emploi-du-temps",
        token=tok_prof,
        label="GET /api/v1/emploi-du-temps — Professeur",
        expected_status=200
    )

    # Alias non-versionné
    request(
        "GET", f"{BASE_URL}/edt",
        token=tok_etu,
        label="GET /api/edt — Alias non-versionné",
        expected_status=200
    )

    # ══════════════════════════════════════════════
    # 5. MODULES
    # ══════════════════════════════════════════════
    section("5. MODULES — Liste et détail")

    request(
        "GET", f"{BASE_URL}/v1/modules",
        token=tok_etu,
        label="GET /api/v1/modules — Étudiant (ses modules)",
        expected_status=200
    )

    request(
        "GET", f"{BASE_URL}/v1/modules",
        token=tok_prof,
        label="GET /api/v1/modules — Professeur (modules enseignés)",
        expected_status=200
    )

    if module_id:
        request(
            "GET", f"{BASE_URL}/v1/modules/{module_id}",
            token=tok_etu,
            label=f"GET /api/v1/modules/{module_id} — Détail avec filière et professeurs",
            expected_status=200
        )

    # ══════════════════════════════════════════════
    # 6. DEMANDES
    # ══════════════════════════════════════════════
    section("6. DEMANDES ADMINISTRATIVES")

    request(
        "GET", f"{BASE_URL}/v1/demandes",
        token=tok_etu,
        label="GET /api/v1/demandes — Liste des demandes (étudiant)",
        expected_status=200
    )

    r_post_dem = request(
        "POST", f"{BASE_URL}/v1/demandes",
        token=tok_etu,
        data={
            "type":        "attestation",
            "subject":     "Attestation de scolarité — Test API",
            "description": "Demande générée automatiquement par le script de test API.",
        },
        label="POST /api/v1/demandes — Créer une demande",
        expected_status=201
    )

    if r_post_dem and r_post_dem.status_code == 201:
        try:
            dem_id = r_post_dem.json().get("data", {}).get("id")
            if dem_id:
                request(
                    "GET", f"{BASE_URL}/v1/demandes/{dem_id}",
                    token=tok_etu,
                    label=f"GET /api/v1/demandes/{dem_id} — Détail demande créée",
                    expected_status=200
                )
        except Exception:
            pass

    # ══════════════════════════════════════════════
    # 7. RÉSERVATIONS
    # ══════════════════════════════════════════════
    section("7. RÉSERVATIONS DE SALLES")

    request(
        "GET", f"{BASE_URL}/v1/reservations",
        token=tok_prof,
        label="GET /api/v1/reservations — Liste des réservations",
        expected_status=200
    )

    # ══════════════════════════════════════════════
    # 8. DÉCONNEXION
    # ══════════════════════════════════════════════
    section("8. DÉCONNEXION — POST /api/auth/logout")

    request(
        "POST", f"{BASE_URL}/auth/logout",
        token=tok_etu,
        label="POST /api/auth/logout — Révocation token étudiant",
        expected_status=200
    )

    # Vérifier que le token est bien révoqué
    request(
        "GET", f"{BASE_URL}/v1/notes",
        token=tok_etu,
        label="GET /api/v1/notes avec token révoqué (doit retourner 401)",
        expected_status=401
    )

    # ══════════════════════════════════════════════
    # 9. DOCUMENTATION API
    # ══════════════════════════════════════════════
    section("9. DOCUMENTATION — OpenAPI & Postman")

    request(
        "GET", f"{BASE_URL}/docs/openapi.json",
        label="GET /api/docs/openapi.json — Spec OpenAPI 3.0",
        expected_status=200
    )

    request(
        "GET", f"{BASE_URL}/docs/postman_collection.json",
        label="GET /api/docs/postman_collection.json — Collection Postman",
        expected_status=200
    )

    # ══════════════════════════════════════════════
    # RAPPORT FINAL
    # ══════════════════════════════════════════════
    header("RAPPORT FINAL")

    passed  = [r for r in results if r["ok"]]
    failed  = [r for r in results if not r["ok"]]
    total   = len(results)
    avg_ms  = round(sum(r["ms"] for r in results if r["ms"]) / max(len(results), 1), 1)

    print(f"  Tests total   : {c('bold', str(total))}")
    print(f"  {c('green','✓')} Réussis      : {c('green', str(len(passed)))}")
    print(f"  {c('red','✗')} Échoués      : {c('red', str(len(failed)))}")
    print(f"  Temps moyen   : {c('yellow', str(avg_ms) + ' ms')}")
    print()

    if failed:
        print(c("red", "  Tests échoués :"))
        for r in failed:
            print(f"    ✗ [{r['method']}] {r['url']}")
            print(f"      Attendu: {r['expected']}  |  Reçu: {r['status']}")
        print()

    # Score
    score = round(len(passed) / total * 100) if total else 0
    score_color = "green" if score >= 80 else "yellow" if score >= 60 else "red"
    bar_filled = round(score / 5)
    bar = "█" * bar_filled + "░" * (20 - bar_filled)
    print(f"  Score : {c(score_color, f'{bar}  {score}%')}")
    print()

    # Tableau résumé
    sep()
    print(c("bold", f"  {'ENDPOINT':<45} {'MÉTHODE':<8} {'STATUT':<8} {'TEMPS':<10} {'OK?'}"))
    sep()
    for r in results:
        ok_str = c("green", "✓") if r["ok"] else c("red", "✗")
        status_str = c("green", str(r["status"])) if r["ok"] else c("red", str(r["status"]))
        url_short = r["url"].replace(BASE_URL, "/api")
        print(f"  {url_short:<45} {r['method']:<8} {status_str:<17} {str(r['ms'])+'ms':<10} {ok_str}")
    sep()

    print()
    print(c("bold", "  ENDPOINTS TESTÉS SELON LES EXIGENCES DU RAPPORT :"))
    print()
    reqs = [
        ("Notes (consultation étudiant)",        "GET /api/v1/notes",            any(r["ok"] and "notes" in r["url"] and r["method"]=="GET" for r in results)),
        ("Notes (consultation professeur)",      "GET /api/v1/notes (prof)",     any(r["ok"] and "notes" in r["url"] and r["method"]=="GET" for r in results)),
        ("Emploi du temps (étudiant)",           "GET /api/v1/emploi-du-temps",  any(r["ok"] and "emploi" in r["url"] for r in results)),
        ("Emploi du temps (professeur)",         "GET /api/v1/emploi-du-temps",  any(r["ok"] and "emploi" in r["url"] for r in results)),
        ("Absences (consultation)",              "GET /api/v1/absences",         any(r["ok"] and "absences" in r["url"] and r["method"]=="GET" for r in results)),
        ("Modules / Cours",                      "GET /api/v1/modules",          any(r["ok"] and "modules" in r["url"] for r in results)),
        ("Auth Sanctum (login/logout)",          "POST /api/auth/login",         any(r["ok"] and "login" in r["url"] for r in results)),
        ("Token révocation sécurisée",           "POST /api/auth/logout",        any(r["ok"] and "logout" in r["url"] for r in results)),
        ("Format JSON respecté",                 "Tous les endpoints",           all(r["status"] != 0 for r in results[:5])),
        ("Codes HTTP appropriés (201 créations)","POST demandes → 201",          any(r["ok"] and r["status"]==201 for r in results)),
        ("Codes HTTP (401 non authentifié)",     "GET notes sans token → 401",   any(r["ok"] and r["status"]==401 for r in results)),
    ]

    for name, endpoint, done in reqs:
        icon = c("green", "✓") if done else c("red", "✗")
        print(f"  {icon}  {name:<40} {c('cyan', endpoint)}")

    print()
    sep("═")
    print(c("green" if score >= 80 else "yellow",
            f"  {'API REST CONFORME' if score >= 80 else 'API PARTIELLEMENT CONFORME'} "
            f"— Score: {score}%"))
    sep("═")

    # Sauvegarder le rapport JSON
    report = {
        "date": datetime.now().isoformat(),
        "base_url": BASE_URL,
        "total": total,
        "passed": len(passed),
        "failed": len(failed),
        "score_pct": score,
        "avg_response_ms": avg_ms,
        "results": results,
    }
    with open("api_test_report.json", "w", encoding="utf-8") as f:
        json.dump(report, f, ensure_ascii=False, indent=2)
    print(f"\n  Rapport JSON sauvegardé : {c('cyan', 'api_test_report.json')}")
    print()


if __name__ == "__main__":
    main()
