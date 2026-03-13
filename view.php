{
  "nbformat": 4,
  "nbformat_minor": 0,
  "metadata": {
    "colab": {
      "provenance": []
    },
    "kernelspec": {
      "name": "python3",
      "display_name": "Python 3"
    },
    "language_info": {
      "name": "python"
    }
  },
  "cells": [
    {
      "cell_type": "markdown",
      "metadata": {
        "id": "0fITF3Gr70gr"
      },
      "source": [
        "# wczytanie plików (JSON, CSV) z dysku lokalnego do Colab katalogu \"content\""
      ]
    },
    {
      "cell_type": "code",
      "execution_count": null,
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/",
          "height": 73
        },
        "id": "D2NOp6Lw7qCd",
        "outputId": "32a66f4c-ab98-4e63-90cd-3aae7d8788b1"
      },
      "outputs": [
        {
          "output_type": "display_data",
          "data": {
            "text/plain": [
              "<IPython.core.display.HTML object>"
            ],
            "text/html": [
              "\n",
              "     <input type=\"file\" id=\"files-5f733218-0bfe-4324-97b6-5cc0e16a6f61\" name=\"files[]\" multiple disabled\n",
              "        style=\"border:none\" />\n",
              "     <output id=\"result-5f733218-0bfe-4324-97b6-5cc0e16a6f61\">\n",
              "      Upload widget is only available when the cell has been executed in the\n",
              "      current browser session. Please rerun this cell to enable.\n",
              "      </output>\n",
              "      <script>// Copyright 2017 Google LLC\n",
              "//\n",
              "// Licensed under the Apache License, Version 2.0 (the \"License\");\n",
              "// you may not use this file except in compliance with the License.\n",
              "// You may obtain a copy of the License at\n",
              "//\n",
              "//      http://www.apache.org/licenses/LICENSE-2.0\n",
              "//\n",
              "// Unless required by applicable law or agreed to in writing, software\n",
              "// distributed under the License is distributed on an \"AS IS\" BASIS,\n",
              "// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.\n",
              "// See the License for the specific language governing permissions and\n",
              "// limitations under the License.\n",
              "\n",
              "/**\n",
              " * @fileoverview Helpers for google.colab Python module.\n",
              " */\n",
              "(function(scope) {\n",
              "function span(text, styleAttributes = {}) {\n",
              "  const element = document.createElement('span');\n",
              "  element.textContent = text;\n",
              "  for (const key of Object.keys(styleAttributes)) {\n",
              "    element.style[key] = styleAttributes[key];\n",
              "  }\n",
              "  return element;\n",
              "}\n",
              "\n",
              "// Max number of bytes which will be uploaded at a time.\n",
              "const MAX_PAYLOAD_SIZE = 100 * 1024;\n",
              "\n",
              "function _uploadFiles(inputId, outputId) {\n",
              "  const steps = uploadFilesStep(inputId, outputId);\n",
              "  const outputElement = document.getElementById(outputId);\n",
              "  // Cache steps on the outputElement to make it available for the next call\n",
              "  // to uploadFilesContinue from Python.\n",
              "  outputElement.steps = steps;\n",
              "\n",
              "  return _uploadFilesContinue(outputId);\n",
              "}\n",
              "\n",
              "// This is roughly an async generator (not supported in the browser yet),\n",
              "// where there are multiple asynchronous steps and the Python side is going\n",
              "// to poll for completion of each step.\n",
              "// This uses a Promise to block the python side on completion of each step,\n",
              "// then passes the result of the previous step as the input to the next step.\n",
              "function _uploadFilesContinue(outputId) {\n",
              "  const outputElement = document.getElementById(outputId);\n",
              "  const steps = outputElement.steps;\n",
              "\n",
              "  const next = steps.next(outputElement.lastPromiseValue);\n",
              "  return Promise.resolve(next.value.promise).then((value) => {\n",
              "    // Cache the last promise value to make it available to the next\n",
              "    // step of the generator.\n",
              "    outputElement.lastPromiseValue = value;\n",
              "    return next.value.response;\n",
              "  });\n",
              "}\n",
              "\n",
              "/**\n",
              " * Generator function which is called between each async step of the upload\n",
              " * process.\n",
              " * @param {string} inputId Element ID of the input file picker element.\n",
              " * @param {string} outputId Element ID of the output display.\n",
              " * @return {!Iterable<!Object>} Iterable of next steps.\n",
              " */\n",
              "function* uploadFilesStep(inputId, outputId) {\n",
              "  const inputElement = document.getElementById(inputId);\n",
              "  inputElement.disabled = false;\n",
              "\n",
              "  const outputElement = document.getElementById(outputId);\n",
              "  outputElement.innerHTML = '';\n",
              "\n",
              "  const pickedPromise = new Promise((resolve) => {\n",
              "    inputElement.addEventListener('change', (e) => {\n",
              "      resolve(e.target.files);\n",
              "    });\n",
              "  });\n",
              "\n",
              "  const cancel = document.createElement('button');\n",
              "  inputElement.parentElement.appendChild(cancel);\n",
              "  cancel.textContent = 'Cancel upload';\n",
              "  const cancelPromise = new Promise((resolve) => {\n",
              "    cancel.onclick = () => {\n",
              "      resolve(null);\n",
              "    };\n",
              "  });\n",
              "\n",
              "  // Wait for the user to pick the files.\n",
              "  const files = yield {\n",
              "    promise: Promise.race([pickedPromise, cancelPromise]),\n",
              "    response: {\n",
              "      action: 'starting',\n",
              "    }\n",
              "  };\n",
              "\n",
              "  cancel.remove();\n",
              "\n",
              "  // Disable the input element since further picks are not allowed.\n",
              "  inputElement.disabled = true;\n",
              "\n",
              "  if (!files) {\n",
              "    return {\n",
              "      response: {\n",
              "        action: 'complete',\n",
              "      }\n",
              "    };\n",
              "  }\n",
              "\n",
              "  for (const file of files) {\n",
              "    const li = document.createElement('li');\n",
              "    li.append(span(file.name, {fontWeight: 'bold'}));\n",
              "    li.append(span(\n",
              "        `(${file.type || 'n/a'}) - ${file.size} bytes, ` +\n",
              "        `last modified: ${\n",
              "            file.lastModifiedDate ? file.lastModifiedDate.toLocaleDateString() :\n",
              "                                    'n/a'} - `));\n",
              "    const percent = span('0% done');\n",
              "    li.appendChild(percent);\n",
              "\n",
              "    outputElement.appendChild(li);\n",
              "\n",
              "    const fileDataPromise = new Promise((resolve) => {\n",
              "      const reader = new FileReader();\n",
              "      reader.onload = (e) => {\n",
              "        resolve(e.target.result);\n",
              "      };\n",
              "      reader.readAsArrayBuffer(file);\n",
              "    });\n",
              "    // Wait for the data to be ready.\n",
              "    let fileData = yield {\n",
              "      promise: fileDataPromise,\n",
              "      response: {\n",
              "        action: 'continue',\n",
              "      }\n",
              "    };\n",
              "\n",
              "    // Use a chunked sending to avoid message size limits. See b/62115660.\n",
              "    let position = 0;\n",
              "    do {\n",
              "      const length = Math.min(fileData.byteLength - position, MAX_PAYLOAD_SIZE);\n",
              "      const chunk = new Uint8Array(fileData, position, length);\n",
              "      position += length;\n",
              "\n",
              "      const base64 = btoa(String.fromCharCode.apply(null, chunk));\n",
              "      yield {\n",
              "        response: {\n",
              "          action: 'append',\n",
              "          file: file.name,\n",
              "          data: base64,\n",
              "        },\n",
              "      };\n",
              "\n",
              "      let percentDone = fileData.byteLength === 0 ?\n",
              "          100 :\n",
              "          Math.round((position / fileData.byteLength) * 100);\n",
              "      percent.textContent = `${percentDone}% done`;\n",
              "\n",
              "    } while (position < fileData.byteLength);\n",
              "  }\n",
              "\n",
              "  // All done.\n",
              "  yield {\n",
              "    response: {\n",
              "      action: 'complete',\n",
              "    }\n",
              "  };\n",
              "}\n",
              "\n",
              "scope.google = scope.google || {};\n",
              "scope.google.colab = scope.google.colab || {};\n",
              "scope.google.colab._files = {\n",
              "  _uploadFiles,\n",
              "  _uploadFilesContinue,\n",
              "};\n",
              "})(self);\n",
              "</script> "
            ]
          },
          "metadata": {}
        },
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "Saving json_example_1.json to json_example_1.json\n"
          ]
        }
      ],
      "source": [
        "from google.colab import files\n",
        "uploaded = files.upload()"
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Idea JSON"
      ],
      "metadata": {
        "id": "9672qTUDZVYQ"
      }
    },
    {
      "cell_type": "markdown",
      "source": [
        "# JSON vs Python - Obiekty i Tablice\n",
        "\n",
        "## 1️⃣ JSON object → Python dict\n",
        "\n",
        "**JSON object** zapisany jest w **klamrach `{}`** i zawiera pary klucz : wartość.\n",
        "\n",
        "**Przykład JSON:**\n",
        "```json\n",
        "{\n",
        "  \"name\": \"Anna\",\n",
        "  \"age\": 30,\n",
        "  \"active\": true\n",
        "}\n",
        "```\n",
        "\n",
        "**Po konwersji w Pythonie (`json.loads()`) staje się dict:**\n",
        "```python\n",
        "{\n",
        "  \"name\": \"Anna\",\n",
        "  \"age\": 30,\n",
        "  \"active\": True\n",
        "}\n",
        "```\n",
        "\n",
        "- `{ ... }` → obiekt JSON  \n",
        "- Każdy klucz JSON staje się kluczem w Python słowniku (`dict`)\n",
        "\n",
        "---\n",
        "\n",
        "## 2️⃣ JSON array → Python list\n",
        "\n",
        "**JSON array** zapisany jest w **nawiasach kwadratowych `[]`** i zawiera elementy w kolejności.\n",
        "\n",
        "**Przykład JSON:**\n",
        "```json\n",
        "[\n",
        "  {\"id\": 1, \"item\": \"Laptop\"},\n",
        "  {\"id\": 2, \"item\": \"Myszka\"}\n",
        "]\n",
        "```\n",
        "\n",
        "**Po konwersji w Pythonie staje się listą:**\n",
        "```python\n",
        "[\n",
        "  {\"id\": 1, \"item\": \"Laptop\"},\n",
        "  {\"id\": 2, \"item\": \"Myszka\"}\n",
        "]\n",
        "```\n",
        "\n",
        "- `[ ... ]` → tablica JSON  \n",
        "- Każdy element listy można pobrać po indeksie  \n",
        "- Elementy listy mogą być liczbami, stringami, obiektami (dict) itd.\n",
        "\n",
        "---\n",
        "\n",
        "## 3️⃣ Podsumowanie typów\n",
        "\n",
        "| JSON type | Python type | Uwagi |\n",
        "|-----------|------------|-------|\n",
        "| object `{ ... }` | dict `{ ... }` | Obiekt JSON → słownik Python |\n",
        "| array `[ ... ]` | list `[ ... ]` | Tablica JSON → lista Python |\n",
        "| string `\"tekst\"` | string `\"tekst\"` | String w JSON → string w Python |\n",
        "| number `123` | int/float `123` | Liczba w JSON → liczba w Python |\n",
        "| true/false | True/False | Boolean JSON → boolean Python |\n",
        "| null | None | Null JSON → None w Python |\n",
        "\n",
        "---\n",
        "\n",
        "W Pythonie: obiekt JSON = słownik (dict) Python\n",
        "\n",
        "python = { \"name\": \"Anna\", \"age\": 30 }\n",
        "\n",
        "{ ... } → oznacza słownik\n",
        "\n",
        "\"name\" i \"age\" → klucze (musi być string w cudzysłowie)\n",
        "\n",
        "\"Anna\" i 30 → wartości (string, liczba, lista, bool, inny słownik itp.)\n"
      ],
      "metadata": {
        "id": "GBp1TpqBJp1k"
      }
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 1 - Analiza JSON w Python\n"
      ],
      "metadata": {
        "id": "RsCiO4lWPqqI"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "import json\n",
        "import pandas as pd\n",
        "\n",
        "#Wczytanie JSON i przerobienie go an obiekt typu dict o nazwie \"data\"\n",
        "with open(\"json_example_1.json\", \"r\", encoding=\"utf-8\") as f:\n",
        "    data = json.load(f)\n",
        "\n",
        "    print(data.keys())\n",
        "\n",
        "from pprint import pprint\n",
        "\n",
        "\n",
        "#Wyświetlenie JSON w postaci obiektu typu dict o nazwie \"data\"\n",
        "print(\"==== CAŁY JSON ====\")\n",
        "print(json.dumps(data, indent=4, ensure_ascii=False))"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "collapsed": true,
        "id": "9IRKfEXgPwk0",
        "outputId": "f622f56a-5302-4db1-f226-94da1ca6a10f"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "dict_keys(['metadata', 'users', 'order_info'])\n",
            "==== CAŁY JSON ====\n",
            "{\n",
            "    \"metadata\": {\n",
            "        \"source\": \"orders_api\",\n",
            "        \"version\": \"1.0\",\n",
            "        \"timestamp\": \"2024-02-01T12:30:00Z\"\n",
            "    },\n",
            "    \"users\": [\n",
            "        {\n",
            "            \"user_id\": 1,\n",
            "            \"name\": \"Adam\",\n",
            "            \"orders\": [\n",
            "                {\n",
            "                    \"order_id\": 101,\n",
            "                    \"items\": [\n",
            "                        \"jabłko\",\n",
            "                        \"banan\"\n",
            "                    ],\n",
            "                    \"total\": 25.5\n",
            "                },\n",
            "                {\n",
            "                    \"order_id\": 102,\n",
            "                    \"items\": [\n",
            "                        \"gruszka\"\n",
            "                    ],\n",
            "                    \"total\": 10.0\n",
            "                }\n",
            "            ]\n",
            "        },\n",
            "        {\n",
            "            \"user_id\": 2,\n",
            "            \"name\": \"Ewa\",\n",
            "            \"orders\": [\n",
            "                {\n",
            "                    \"order_id\": 103,\n",
            "                    \"items\": [\n",
            "                        \"czekolada\",\n",
            "                        \"kawa\"\n",
            "                    ],\n",
            "                    \"total\": 32.0\n",
            "                }\n",
            "            ]\n",
            "        }\n",
            "    ],\n",
            "    \"order_info\": [\n",
            "        {\n",
            "            \"order_id\": 101,\n",
            "            \"shop\": \"sklep_A\",\n",
            "            \"date\": \"2024-01-01\"\n",
            "        },\n",
            "        {\n",
            "            \"order_id\": 102,\n",
            "            \"shop\": \"sklep_B\",\n",
            "            \"date\": \"2024-01-05\"\n",
            "        },\n",
            "        {\n",
            "            \"order_id\": 103,\n",
            "            \"shop\": \"sklep_A\",\n",
            "            \"date\": \"2024-01-08\"\n",
            "        }\n",
            "    ]\n",
            "}\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Wyświetlenie struktury JSON\n",
        "print(\"\\n==== STRUKTURA (EXPLORER) ====\")\n",
        "def explore(obj, indent=0):\n",
        "    pad = \" \" * indent\n",
        "\n",
        "    if isinstance(obj, dict):\n",
        "        for k, v in obj.items():\n",
        "            print(f\"{pad}{k}: {type(v).__name__}\")\n",
        "            explore(v, indent + 4)\n",
        "    elif isinstance(obj, list):\n",
        "        print(f\"{pad}list[{len(obj)}]\")\n",
        "        if len(obj) > 0:\n",
        "            explore(obj[0], indent + 4)\n",
        "\n",
        "explore(data)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "collapsed": true,
        "id": "wwDHJ2YJSOf4",
        "outputId": "8ec36f45-211e-4952-f670-7bf7cd25bdc3"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "==== STRUKTURA (EXPLORER) ====\n",
            "metadata: dict\n",
            "    source: str\n",
            "    version: str\n",
            "    timestamp: str\n",
            "users: list\n",
            "    list[2]\n",
            "        user_id: int\n",
            "        name: str\n",
            "        orders: list\n",
            "            list[2]\n",
            "                order_id: int\n",
            "                items: list\n",
            "                    list[2]\n",
            "                total: float\n",
            "order_info: list\n",
            "    list[3]\n",
            "        order_id: int\n",
            "        shop: str\n",
            "        date: str\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Idea json_normalize\n",
        "\n",
        "json_normalize - funckja w Python, która automatyzuje spłaszczanie JSON:\n",
        "\n",
        "(data)- źródło danych\n",
        "\n",
        "(record_path) - która tablica ma być \"rozłożona\" na wiersze  \n",
        "\n",
        "(meta) - pola nadrzędne, które mają być powielone w każdym wierszu  \n",
        "\n",
        "Biblioteka roboczo iteruje po tablicach, budując DataFrame w jednym kroku"
      ],
      "metadata": {
        "id": "kDjKVCPd6mPR"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "#zastosowanie polecenia json_normalize do utworzenia dataframe \"df_orders\"\n",
        "\n",
        "from pandas import json_normalize\n",
        "\n",
        "df_orders = json_normalize(\n",
        "    data['users'], #analizowany obiekt \"data\" i głowna lista \"users\"\n",
        "    record_path=['orders','items'],  # tablica do rozwinięcia\n",
        "    meta=['user_id','name',['orders','order_id'],['orders','total']],#elementy, które mają być powtórzone\n",
        "    errors='ignore' #jak będzie lista pusta, wtedy program działa dalej (może się zdarzyć, że jest osoba w JSON, ale nic nie kupiła)\n",
        ")\n",
        "print(df_orders)\n",
        "df_orders = df_orders.rename(columns={0: 'item'})\n",
        "df_orders = df_orders.rename(columns={'orders.order_id':'order_id', 'orders.total':'total'})\n",
        "print(df_orders)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "collapsed": true,
        "id": "nRZs-WAe6_dL",
        "outputId": "7f027163-6fef-423a-be7e-4b0b22176d60"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "           0 user_id  name orders.order_id orders.total\n",
            "0     jabłko       1  Adam             101         25.5\n",
            "1      banan       1  Adam             101         25.5\n",
            "2    gruszka       1  Adam             102         10.0\n",
            "3  czekolada       2   Ewa             103         32.0\n",
            "4       kawa       2   Ewa             103         32.0\n",
            "        item user_id  name order_id total\n",
            "0     jabłko       1  Adam      101  25.5\n",
            "1      banan       1  Adam      101  25.5\n",
            "2    gruszka       1  Adam      102  10.0\n",
            "3  czekolada       2   Ewa      103  32.0\n",
            "4       kawa       2   Ewa      103  32.0\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [],
      "metadata": {
        "id": "2lOZX3VwO_if"
      },
      "execution_count": null,
      "outputs": []
    },
    {
      "cell_type": "code",
      "source": [
        "#utworzenie dataframe w przypadku listy 'order_info'\n",
        "\n",
        "df_info = pd.DataFrame(data['order_info'])\n",
        "print(df_info)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "1HRe0msN9DzS",
        "outputId": "20460e22-8c71-4cd0-8c64-862c3b39cf6f"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "   order_id     shop        date\n",
            "0       101  sklep_A  2024-01-01\n",
            "1       102  sklep_B  2024-01-05\n",
            "2       103  sklep_A  2024-01-08\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#złączenie obydwu obiektów dataframe \"df_orders\" oraz \"df_info\"  za pomocą outerjoin - polecenie merge\n",
        "df_final = df_orders.merge(df_info, on='order_id', how='left')\n",
        "print(df_final)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "lL6_LgWI9qwT",
        "outputId": "9bd3578e-89a5-4327-e91e-a36c2ac86236"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "        item user_id  name order_id total     shop        date\n",
            "0     jabłko       1  Adam      101  25.5  sklep_A  2024-01-01\n",
            "1      banan       1  Adam      101  25.5  sklep_A  2024-01-01\n",
            "2    gruszka       1  Adam      102  10.0  sklep_B  2024-01-05\n",
            "3  czekolada       2   Ewa      103  32.0  sklep_A  2024-01-08\n",
            "4       kawa       2   Ewa      103  32.0  sklep_A  2024-01-08\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        " #Dodajemy obiekt dict \"metadata\" jako kolumny\n",
        "\n",
        "for key, value in data['metadata'].items():\n",
        "    df_final[key] = value\n",
        "\n",
        "# Wyświetlamy wynik ostateczny\n",
        "print(df_final)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "aWDDtE7OQIa7",
        "outputId": "b71e30b0-401d-45ff-a4cc-9beeb07e5c8f"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "        item user_id  name order_id total     shop        date      source  \\\n",
            "0     jabłko       1  Adam      101  25.5  sklep_A  2024-01-01  orders_api   \n",
            "1      banan       1  Adam      101  25.5  sklep_A  2024-01-01  orders_api   \n",
            "2    gruszka       1  Adam      102  10.0  sklep_B  2024-01-05  orders_api   \n",
            "3  czekolada       2   Ewa      103  32.0  sklep_A  2024-01-08  orders_api   \n",
            "4       kawa       2   Ewa      103  32.0  sklep_A  2024-01-08  orders_api   \n",
            "\n",
            "  version             timestamp  \n",
            "0     1.0  2024-02-01T12:30:00Z  \n",
            "1     1.0  2024-02-01T12:30:00Z  \n",
            "2     1.0  2024-02-01T12:30:00Z  \n",
            "3     1.0  2024-02-01T12:30:00Z  \n",
            "4     1.0  2024-02-01T12:30:00Z  \n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 1 - Analiza JSON w Spark"
      ],
      "metadata": {
        "id": "4cifi8jUvyIu"
      }
    },
    {
      "cell_type": "code",
      "execution_count": null,
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "4zUmO_mvuhlO",
        "outputId": "13b4dce9-6ac6-49f5-e606-115946fb822f"
      },
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "Requirement already satisfied: pyspark in /usr/local/lib/python3.12/dist-packages (4.0.1)\n",
            "Requirement already satisfied: py4j==0.10.9.9 in /usr/local/lib/python3.12/dist-packages (from pyspark) (0.10.9.9)\n"
          ]
        }
      ],
      "source": [
        "# --- Instalacja pyspark ---\n",
        "!pip install pyspark"
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Wczytanie blibliotek i otwarcie sesji w Sparku\n",
        "# ---   Import bibliotek ---\n",
        "from pyspark.sql import SparkSession\n",
        "from pyspark.sql.functions import explode, col\n",
        "\n",
        "# ---   Tworzymy sesję Spark ---\n",
        "spark = SparkSession.builder.appName(\"JSON\").getOrCreate()\n"
      ],
      "metadata": {
        "id": "Q_gxQZhM05QF"
      },
      "execution_count": null,
      "outputs": []
    },
    {
      "cell_type": "code",
      "source": [
        "# Wczytanie JSON do Spark, pokazanie jego struktury i zawartości\n",
        "# ---   Wczytujemy plik JSON ---\n",
        "# WAŻNE: multiline=True, bo JSON jest zapisany w wielu liniach\n",
        "df = spark.read.option(\"multiline\", \"true\").json(\"/content/json_example_1.json\")\n",
        "\n",
        "print(\"=== Oryginalna struktura ===\")\n",
        "df.printSchema()\n",
        "df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "0mKquRl41QsZ",
        "outputId": "4b72ff41-8b49-46be-deee-b8da8809cbcd"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== Oryginalna struktura ===\n",
            "root\n",
            " |-- metadata: struct (nullable = true)\n",
            " |    |-- source: string (nullable = true)\n",
            " |    |-- timestamp: string (nullable = true)\n",
            " |    |-- version: string (nullable = true)\n",
            " |-- order_info: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- date: string (nullable = true)\n",
            " |    |    |-- order_id: long (nullable = true)\n",
            " |    |    |-- shop: string (nullable = true)\n",
            " |-- users: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- name: string (nullable = true)\n",
            " |    |    |-- orders: array (nullable = true)\n",
            " |    |    |    |-- element: struct (containsNull = true)\n",
            " |    |    |    |    |-- items: array (nullable = true)\n",
            " |    |    |    |    |    |-- element: string (containsNull = true)\n",
            " |    |    |    |    |-- order_id: long (nullable = true)\n",
            " |    |    |    |    |-- total: double (nullable = true)\n",
            " |    |    |-- user_id: long (nullable = true)\n",
            "\n",
            "+---------------------------------------+------------------------------------------------------------------------------------+---------------------------------------------------------------------------------------------------------------+\n",
            "|metadata                               |order_info                                                                          |users                                                                                                          |\n",
            "+---------------------------------------+------------------------------------------------------------------------------------+---------------------------------------------------------------------------------------------------------------+\n",
            "|{orders_api, 2024-02-01T12:30:00Z, 1.0}|[{2024-01-01, 101, sklep_A}, {2024-01-05, 102, sklep_B}, {2024-01-08, 103, sklep_A}]|[{Adam, [{[jabłko, banan], 101, 25.5}, {[gruszka], 102, 10.0}], 1}, {Ewa, [{[czekolada, kawa], 103, 32.0}], 2}]|\n",
            "+---------------------------------------+------------------------------------------------------------------------------------+---------------------------------------------------------------------------------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Rozpakowanie listy użytkowników (users)\n",
        "# explode zamienia listę users na osobne wiersze, zaczynamy od kolumny users\n",
        "users_df = df.select(explode(col(\"users\")).alias(\"user\"))\n",
        "\n",
        "print(\"=== users_df ===\")\n",
        "users_df.printSchema()\n",
        "users_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "4svR990M-Dfw",
        "outputId": "cf7a3872-e4e3-4387-b1e8-f50277ac1805"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== users_df ===\n",
            "root\n",
            " |-- user: struct (nullable = true)\n",
            " |    |-- name: string (nullable = true)\n",
            " |    |-- orders: array (nullable = true)\n",
            " |    |    |-- element: struct (containsNull = true)\n",
            " |    |    |    |-- items: array (nullable = true)\n",
            " |    |    |    |    |-- element: string (containsNull = true)\n",
            " |    |    |    |-- order_id: long (nullable = true)\n",
            " |    |    |    |-- total: double (nullable = true)\n",
            " |    |-- user_id: long (nullable = true)\n",
            "\n",
            "+-----------------------------------------------------------------+\n",
            "|user                                                             |\n",
            "+-----------------------------------------------------------------+\n",
            "|{Adam, [{[jabłko, banan], 101, 25.5}, {[gruszka], 102, 10.0}], 1}|\n",
            "|{Ewa, [{[czekolada, kawa], 103, 32.0}], 2}                       |\n",
            "+-----------------------------------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Rozpakowanie zamówień (orders) dla każdego użytkownika\n",
        "# każdy użytkownik może mieć wiele zamówień -> kolejny explode\n",
        "orders_df = users_df.select(\n",
        "    col(\"user.user_id\"),\n",
        "    col(\"user.name\"),\n",
        "    explode(col(\"user.orders\")).alias(\"order\")\n",
        ")\n",
        "\n",
        "print(\"=== orders_df ===\")\n",
        "orders_df.printSchema()\n",
        "orders_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "IehG7pp0-6Db",
        "outputId": "909532cd-1ab7-4f40-d427-6e208f1072ab"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== orders_df ===\n",
            "root\n",
            " |-- user_id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- order: struct (nullable = true)\n",
            " |    |-- items: array (nullable = true)\n",
            " |    |    |-- element: string (containsNull = true)\n",
            " |    |-- order_id: long (nullable = true)\n",
            " |    |-- total: double (nullable = true)\n",
            "\n",
            "+-------+----+------------------------------+\n",
            "|user_id|name|order                         |\n",
            "+-------+----+------------------------------+\n",
            "|1      |Adam|{[jabłko, banan], 101, 25.5}  |\n",
            "|1      |Adam|{[gruszka], 102, 10.0}        |\n",
            "|2      |Ewa |{[czekolada, kawa], 103, 32.0}|\n",
            "+-------+----+------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# Rozpakowanie listy produktów (items) w każdym zamówieniu\n",
        "# każde zamówienie ma listę items -> kolejny explode\n",
        "items_df = orders_df.select(\n",
        "    col(\"user_id\"),\n",
        "    col(\"name\"),\n",
        "    col(\"order.order_id\"),\n",
        "    explode(col(\"order.items\")).alias(\"item\"),\n",
        "    col(\"order.total\")\n",
        ")\n",
        "\n",
        "#explode(col(\"order.items\")) — „rozszerza” listę umiejętności: każdy element listy staje się osobnym wierszem.\n",
        "#.alias(\"item\") — zmienia nazwę kolumny z order.items na item\n",
        "\n",
        ".alias(\"skill\") — zmienia nazwę kolumny z skills na skill.\n",
        "print(\"=== items_df ===\")\n",
        "items_df.printSchema()\n",
        "items_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "fxcSqmqk_RT1",
        "outputId": "3b43209d-8cc3-4aea-f137-a04a5d607006"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== items_df ===\n",
            "root\n",
            " |-- user_id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- order_id: long (nullable = true)\n",
            " |-- item: string (nullable = true)\n",
            " |-- total: double (nullable = true)\n",
            "\n",
            "+-------+----+--------+---------+-----+\n",
            "|user_id|name|order_id|item     |total|\n",
            "+-------+----+--------+---------+-----+\n",
            "|1      |Adam|101     |jabłko   |25.5 |\n",
            "|1      |Adam|101     |banan    |25.5 |\n",
            "|1      |Adam|102     |gruszka  |10.0 |\n",
            "|2      |Ewa |103     |czekolada|32.0 |\n",
            "|2      |Ewa |103     |kawa     |32.0 |\n",
            "+-------+----+--------+---------+-----+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Spłaszczenie order_info\n",
        "# explode order_info – każdy element listy to jeden rekord\n",
        "order_info_df = df.select(explode(col(\"order_info\")).alias(\"info\")).select(\n",
        "    col(\"info.order_id\"),\n",
        "    col(\"info.shop\"),\n",
        "    col(\"info.date\")\n",
        ")\n",
        "\n",
        "print(\"=== order_info_df ===\")\n",
        "order_info_df.printSchema()\n",
        "order_info_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "BsjvTCD_AUcf",
        "outputId": "9b371b5b-edee-4ead-b165-02b63e56de1d"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== order_info_df ===\n",
            "root\n",
            " |-- order_id: long (nullable = true)\n",
            " |-- shop: string (nullable = true)\n",
            " |-- date: string (nullable = true)\n",
            "\n",
            "+--------+-------+----------+\n",
            "|order_id|shop   |date      |\n",
            "+--------+-------+----------+\n",
            "|101     |sklep_A|2024-01-01|\n",
            "|102     |sklep_B|2024-01-05|\n",
            "|103     |sklep_A|2024-01-08|\n",
            "+--------+-------+----------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Połączenie items_df z order_info (czyli połączenie tej części \"users\" z częścią \"order_info\")\n",
        "# połączenie po order_id\n",
        "final_df = items_df.join(order_info_df, on=\"order_id\", how=\"left\")\n",
        "\n",
        "print(\"=== final_df (po join) ===\")\n",
        "final_df.printSchema()\n",
        "final_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "qd7CTqBCAa1t",
        "outputId": "ba9b79b9-2e10-445d-c54a-90853020287d"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== final_df (po join) ===\n",
            "root\n",
            " |-- order_id: long (nullable = true)\n",
            " |-- user_id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- item: string (nullable = true)\n",
            " |-- total: double (nullable = true)\n",
            " |-- shop: string (nullable = true)\n",
            " |-- date: string (nullable = true)\n",
            "\n",
            "+--------+-------+----+---------+-----+-------+----------+\n",
            "|order_id|user_id|name|item     |total|shop   |date      |\n",
            "+--------+-------+----+---------+-----+-------+----------+\n",
            "|101     |1      |Adam|jabłko   |25.5 |sklep_A|2024-01-01|\n",
            "|101     |1      |Adam|banan    |25.5 |sklep_A|2024-01-01|\n",
            "|102     |1      |Adam|gruszka  |10.0 |sklep_B|2024-01-05|\n",
            "|103     |2      |Ewa |czekolada|32.0 |sklep_A|2024-01-08|\n",
            "|103     |2      |Ewa |kawa     |32.0 |sklep_A|2024-01-08|\n",
            "+--------+-------+----+---------+-----+-------+----------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# --- Dodanie metadanych (struct -> kolumny) ---\n",
        "# metadata to jeden obiekt, więc pobieramy wartości jako pierwszy wiersz\n",
        "from pyspark.sql.functions import explode, col, lit\n",
        "metadata_row = df.select(\"metadata.*\").first().asDict()\n",
        "\n",
        "# dodajemy każdą wartość jako nową kolumnę w final_df\n",
        "for key, value in metadata_row.items():\n",
        "    final_df = final_df.withColumn(key, lit(value))\n",
        "\n",
        "print(\"=== final_df (spłaszczony + metadata) ===\")\n",
        "final_df.printSchema()\n",
        "final_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "guL2uf2tCSpR",
        "outputId": "0a364512-f6df-4689-9e5e-8725a38bf435"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== final_df (spłaszczony + metadata) ===\n",
            "root\n",
            " |-- order_id: long (nullable = true)\n",
            " |-- user_id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- item: string (nullable = true)\n",
            " |-- total: double (nullable = true)\n",
            " |-- shop: string (nullable = true)\n",
            " |-- date: string (nullable = true)\n",
            " |-- source: string (nullable = false)\n",
            " |-- timestamp: string (nullable = false)\n",
            " |-- version: string (nullable = false)\n",
            "\n",
            "+--------+-------+----+---------+-----+-------+----------+----------+--------------------+-------+\n",
            "|order_id|user_id|name|item     |total|shop   |date      |source    |timestamp           |version|\n",
            "+--------+-------+----+---------+-----+-------+----------+----------+--------------------+-------+\n",
            "|101     |1      |Adam|jabłko   |25.5 |sklep_A|2024-01-01|orders_api|2024-02-01T12:30:00Z|1.0    |\n",
            "|101     |1      |Adam|banan    |25.5 |sklep_A|2024-01-01|orders_api|2024-02-01T12:30:00Z|1.0    |\n",
            "|102     |1      |Adam|gruszka  |10.0 |sklep_B|2024-01-05|orders_api|2024-02-01T12:30:00Z|1.0    |\n",
            "|103     |2      |Ewa |czekolada|32.0 |sklep_A|2024-01-08|orders_api|2024-02-01T12:30:00Z|1.0    |\n",
            "|103     |2      |Ewa |kawa     |32.0 |sklep_A|2024-01-08|orders_api|2024-02-01T12:30:00Z|1.0    |\n",
            "+--------+-------+----+---------+-----+-------+----------+----------+--------------------+-------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Zapis do CSV\n",
        "# zapisujemy do folderu /content/output_csv/\n",
        "# scal wszystkie partycje w jeden plik CSV\n",
        "final_df.coalesce(1).write.mode(\"overwrite\").option(\"header\", \"true\").csv(\"/content/output_csv_single\")\n"
      ],
      "metadata": {
        "id": "4vDuM2mpBEAN"
      },
      "execution_count": null,
      "outputs": []
    },
    {
      "cell_type": "code",
      "source": [
        "#Zapis do Parquet\n",
        "# zapisujemy do folderu /content/output_parquet/\n",
        "final_df.write.mode(\"overwrite\").parquet(\"/content/output_parquet\")\n"
      ],
      "metadata": {
        "id": "bmoApLfLBnJd"
      },
      "execution_count": null,
      "outputs": []
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 2 - Analiza JSON w Python"
      ],
      "metadata": {
        "id": "4slM7Mo4Ql9c"
      }
    },
    {
      "cell_type": "markdown",
      "source": [
        "Wczytanie JSON do Python do obiektu \"data\""
      ],
      "metadata": {
        "id": "fNOwb4YnysD1"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "import json\n",
        "import pandas as pd\n",
        "from pandas import json_normalize\n",
        "\n",
        "#Wczytanie JSON i przerobienie go an obiekt typu dict o nazwie \"data\"\n",
        "with open(\"complex_data.json\", \"r\", encoding=\"utf-8\") as f:\n",
        "    data = json.load(f)\n",
        "\n",
        "  #Wyświetlenie JSON w postaci obiektu typu dict o nazwie \"data\"\n",
        "print(\"==== CAŁY JSON ====\")\n",
        "print(json.dumps(data, indent=4, ensure_ascii=False))\n",
        "\n"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "vHQc8_jrCbdl",
        "outputId": "95e49c3e-aad7-44f6-922e-a6d50fc250d8"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "==== CAŁY JSON ====\n",
            "{\n",
            "    \"company\": \"TechNova\",\n",
            "    \"departments\": [\n",
            "        {\n",
            "            \"name\": \"Engineering\",\n",
            "            \"budget\": 1200000,\n",
            "            \"teams\": [\n",
            "                {\n",
            "                    \"team_name\": \"Backend\",\n",
            "                    \"members\": [\n",
            "                        {\n",
            "                            \"id\": 1,\n",
            "                            \"name\": \"Alice\",\n",
            "                            \"skills\": [\n",
            "                                \"Python\",\n",
            "                                \"Django\"\n",
            "                            ],\n",
            "                            \"salary\": 95000\n",
            "                        },\n",
            "                        {\n",
            "                            \"id\": 2,\n",
            "                            \"name\": \"Bob\",\n",
            "                            \"skills\": [\n",
            "                                \"Go\",\n",
            "                                \"Kubernetes\"\n",
            "                            ],\n",
            "                            \"salary\": 98000\n",
            "                        }\n",
            "                    ]\n",
            "                },\n",
            "                {\n",
            "                    \"team_name\": \"Frontend\",\n",
            "                    \"members\": [\n",
            "                        {\n",
            "                            \"id\": 3,\n",
            "                            \"name\": \"Charlie\",\n",
            "                            \"skills\": [\n",
            "                                \"React\",\n",
            "                                \"TypeScript\"\n",
            "                            ],\n",
            "                            \"salary\": 92000\n",
            "                        },\n",
            "                        {\n",
            "                            \"id\": 4,\n",
            "                            \"name\": \"Diana\",\n",
            "                            \"skills\": [\n",
            "                                \"Vue\",\n",
            "                                \"CSS\"\n",
            "                            ],\n",
            "                            \"salary\": 90000\n",
            "                        }\n",
            "                    ]\n",
            "                }\n",
            "            ]\n",
            "        },\n",
            "        {\n",
            "            \"name\": \"Marketing\",\n",
            "            \"budget\": 500000,\n",
            "            \"teams\": [\n",
            "                {\n",
            "                    \"team_name\": \"Digital\",\n",
            "                    \"members\": [\n",
            "                        {\n",
            "                            \"id\": 5,\n",
            "                            \"name\": \"Eve\",\n",
            "                            \"skills\": [\n",
            "                                \"SEO\",\n",
            "                                \"Analytics\"\n",
            "                            ],\n",
            "                            \"salary\": 70000\n",
            "                        }\n",
            "                    ]\n",
            "                }\n",
            "            ]\n",
            "        }\n",
            "    ],\n",
            "    \"founded\": 2010\n",
            "}\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# Spłaszczanie struktur\n",
        "df = json_normalize(\n",
        "    data,\n",
        "    record_path=[\"departments\", \"teams\", \"members\"],\n",
        "    meta=[\n",
        "        \"company\",\n",
        "        \"founded\",\n",
        "        [\"departments\", \"name\"],\n",
        "        [\"departments\", \"budget\"],\n",
        "        [\"departments\", \"teams\", \"team_name\"]\n",
        "    ],\n",
        "    errors=\"ignore\"\n",
        ")\n",
        "\n",
        "print(df)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "75tS2Hs4RNx0",
        "outputId": "478f6655-cdc5-425c-bd82-f65697baea27"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "   id     name               skills  salary   company founded  \\\n",
            "0   1    Alice     [Python, Django]   95000  TechNova    2010   \n",
            "1   2      Bob     [Go, Kubernetes]   98000  TechNova    2010   \n",
            "2   3  Charlie  [React, TypeScript]   92000  TechNova    2010   \n",
            "3   4    Diana           [Vue, CSS]   90000  TechNova    2010   \n",
            "4   5      Eve     [SEO, Analytics]   70000  TechNova    2010   \n",
            "\n",
            "  departments.name departments.budget departments.teams.team_name  \n",
            "0      Engineering            1200000                     Backend  \n",
            "1      Engineering            1200000                     Backend  \n",
            "2      Engineering            1200000                    Frontend  \n",
            "3      Engineering            1200000                    Frontend  \n",
            "4        Marketing             500000                     Digital  \n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#rozwinięcie pola \"skills\"\n",
        "# wariant 1:  Rozwinięcie tablicy skills na osobne wiersze\n",
        "df = df.explode(\"skills\")\n",
        "\n",
        "print(df)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "A9E2yysZHXJG",
        "outputId": "c21638ae-5580-4b0a-95ce-71e8f54aa5dd"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "   id     name      skills  salary   company founded departments.name  \\\n",
            "0   1    Alice      Python   95000  TechNova    2010      Engineering   \n",
            "0   1    Alice      Django   95000  TechNova    2010      Engineering   \n",
            "1   2      Bob          Go   98000  TechNova    2010      Engineering   \n",
            "1   2      Bob  Kubernetes   98000  TechNova    2010      Engineering   \n",
            "2   3  Charlie       React   92000  TechNova    2010      Engineering   \n",
            "2   3  Charlie  TypeScript   92000  TechNova    2010      Engineering   \n",
            "3   4    Diana         Vue   90000  TechNova    2010      Engineering   \n",
            "3   4    Diana         CSS   90000  TechNova    2010      Engineering   \n",
            "4   5      Eve         SEO   70000  TechNova    2010        Marketing   \n",
            "4   5      Eve   Analytics   70000  TechNova    2010        Marketing   \n",
            "\n",
            "  departments.budget departments.teams.team_name  \n",
            "0            1200000                     Backend  \n",
            "0            1200000                     Backend  \n",
            "1            1200000                     Backend  \n",
            "1            1200000                     Backend  \n",
            "2            1200000                    Frontend  \n",
            "2            1200000                    Frontend  \n",
            "3            1200000                    Frontend  \n",
            "3            1200000                    Frontend  \n",
            "4             500000                     Digital  \n",
            "4             500000                     Digital  \n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [],
      "metadata": {
        "id": "35aufHhFTxl_"
      },
      "execution_count": null,
      "outputs": []
    },
    {
      "cell_type": "code",
      "source": [
        "#wariant 2 - rozwinięcie skills w kolumny\n",
        "# Spłaszczanie struktur\n",
        "from pandas import json_normalize\n",
        "df = json_normalize(\n",
        "    data,\n",
        "    record_path=[\"departments\", \"teams\", \"members\"],\n",
        "    meta=[\n",
        "        \"company\",\n",
        "        \"founded\",\n",
        "        [\"departments\", \"name\"],\n",
        "        [\"departments\", \"budget\"],\n",
        "        [\"departments\", \"teams\", \"team_name\"]\n",
        "    ],\n",
        "    errors=\"ignore\"\n",
        ")\n",
        "print(df)\n",
        "print()\n",
        "\n",
        "#zrobieni dwóch kolumn skills\n",
        "#ustalenie maksymalnej liczby kolumn jak maksymalnej liczby umiejętności\n",
        "max_len = df[\"skills\"].apply(len).max()\n",
        "print(max_len)\n",
        "print()\n",
        "\n",
        "#tworzymy nowy obiekt dataframe z dwoma nowymi kolumnami skill1, skill2\n",
        "skills_df = pd.DataFrame(\n",
        "    df[\"skills\"].to_list(),\n",
        "    columns=[f\"skill_{i+1}\" for i in range(max_len)]\n",
        ")\n",
        "print(skills_df)\n",
        "print()\n",
        "\n",
        "#połącznie dwóch dataframe po kolumnach (axois=1), połączenie dataframe \"df\" i dataframe \"skills_df\", wyrzucenie kolumny skills z obiektu \"df\"\n",
        "df_final = pd.concat([df.drop(columns=[\"skills\"]), skills_df], axis=1)\n",
        "\n",
        "print(df_final)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "o9N7-wHbJLu5",
        "outputId": "f2d044db-8937-486b-cabe-e209839d187f",
        "collapsed": true
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "   id     name               skills  salary   company founded  \\\n",
            "0   1    Alice     [Python, Django]   95000  TechNova    2010   \n",
            "1   2      Bob     [Go, Kubernetes]   98000  TechNova    2010   \n",
            "2   3  Charlie  [React, TypeScript]   92000  TechNova    2010   \n",
            "3   4    Diana           [Vue, CSS]   90000  TechNova    2010   \n",
            "4   5      Eve     [SEO, Analytics]   70000  TechNova    2010   \n",
            "\n",
            "  departments.name departments.budget departments.teams.team_name  \n",
            "0      Engineering            1200000                     Backend  \n",
            "1      Engineering            1200000                     Backend  \n",
            "2      Engineering            1200000                    Frontend  \n",
            "3      Engineering            1200000                    Frontend  \n",
            "4        Marketing             500000                     Digital  \n",
            "\n",
            "2\n",
            "\n",
            "  skill_1     skill_2\n",
            "0  Python      Django\n",
            "1      Go  Kubernetes\n",
            "2   React  TypeScript\n",
            "3     Vue         CSS\n",
            "4     SEO   Analytics\n",
            "\n",
            "   id     name  salary   company founded departments.name departments.budget  \\\n",
            "0   1    Alice   95000  TechNova    2010      Engineering            1200000   \n",
            "1   2      Bob   98000  TechNova    2010      Engineering            1200000   \n",
            "2   3  Charlie   92000  TechNova    2010      Engineering            1200000   \n",
            "3   4    Diana   90000  TechNova    2010      Engineering            1200000   \n",
            "4   5      Eve   70000  TechNova    2010        Marketing             500000   \n",
            "\n",
            "  departments.teams.team_name skill_1     skill_2  \n",
            "0                     Backend  Python      Django  \n",
            "1                     Backend      Go  Kubernetes  \n",
            "2                    Frontend   React  TypeScript  \n",
            "3                    Frontend     Vue         CSS  \n",
            "4                     Digital     SEO   Analytics  \n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 2 - Analiza JSON w Spark"
      ],
      "metadata": {
        "id": "PaaFvRGqO9Ql"
      }
    },
    {
      "cell_type": "code",
      "execution_count": null,
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "outputId": "dd812537-85da-4894-ebee-38bf46a9328c",
        "id": "eB8fjMXJPFSB"
      },
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "Requirement already satisfied: pyspark in /usr/local/lib/python3.12/dist-packages (4.0.1)\n",
            "Requirement already satisfied: py4j==0.10.9.9 in /usr/local/lib/python3.12/dist-packages (from pyspark) (0.10.9.9)\n"
          ]
        }
      ],
      "source": [
        "# --- Instalacja pyspark ---\n",
        "!pip install pyspark"
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Wczytanie blibliotek i otwarcie sesji w Sparku\n",
        "# ---   Import bibliotek ---\n",
        "from pyspark.sql import SparkSession\n",
        "from pyspark.sql.functions import explode, col\n",
        "\n",
        "# ---   Tworzymy sesję Spark ---\n",
        "spark = SparkSession.builder.appName(\"JSON\").getOrCreate()\n"
      ],
      "metadata": {
        "id": "Muu4sIdfPFSD"
      },
      "execution_count": null,
      "outputs": []
    },
    {
      "cell_type": "code",
      "source": [
        "# Wczytanie JSON do Spark, pokazanie jego struktury i zawartości\n",
        "# ---   Wczytujemy plik JSON ---\n",
        "# WAŻNE: multiline=True, bo JSON jest zapisany w wielu liniach\n",
        "df = spark.read.option(\"multiline\", \"true\").json(\"/content/complex_data.json\")\n",
        "\n",
        "print(\"=== Oryginalny DataFrame ===\")\n",
        "df.printSchema()\n",
        "df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "outputId": "ec1f8931-77bd-412b-b299-cabdc971c9de",
        "id": "YfeLfMZoPFSD"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== Oryginalny DataFrame ===\n",
            "root\n",
            " |-- company: string (nullable = true)\n",
            " |-- departments: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- budget: long (nullable = true)\n",
            " |    |    |-- name: string (nullable = true)\n",
            " |    |    |-- teams: array (nullable = true)\n",
            " |    |    |    |-- element: struct (containsNull = true)\n",
            " |    |    |    |    |-- members: array (nullable = true)\n",
            " |    |    |    |    |    |-- element: struct (containsNull = true)\n",
            " |    |    |    |    |    |    |-- id: long (nullable = true)\n",
            " |    |    |    |    |    |    |-- name: string (nullable = true)\n",
            " |    |    |    |    |    |    |-- salary: long (nullable = true)\n",
            " |    |    |    |    |    |    |-- skills: array (nullable = true)\n",
            " |    |    |    |    |    |    |    |-- element: string (containsNull = true)\n",
            " |    |    |    |    |-- team_name: string (nullable = true)\n",
            " |-- founded: long (nullable = true)\n",
            "\n",
            "+--------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+-------+\n",
            "|company |departments                                                                                                                                                                                                                                                                  |founded|\n",
            "+--------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+-------+\n",
            "|TechNova|[{1200000, Engineering, [{[{1, Alice, 95000, [Python, Django]}, {2, Bob, 98000, [Go, Kubernetes]}], Backend}, {[{3, Charlie, 92000, [React, TypeScript]}, {4, Diana, 90000, [Vue, CSS]}], Frontend}]}, {500000, Marketing, [{[{5, Eve, 70000, [SEO, Analytics]}], Digital}]}]|2010   |\n",
            "+--------+-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+-------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#rozpakowanie listy działów (departments)\n",
        "# explode zamienia listę \"departments\" na osobne wiersze, zaczynamy od kolumny users\n",
        "departments_df = df.select(\n",
        "    col(\"company\"),\n",
        "    col(\"founded\"),\n",
        "    explode(col(\"departments\")).alias(\"department\")\n",
        ")\n",
        "\n",
        "print(\"=== departments_df ===\")\n",
        "departments_df.printSchema()\n",
        "departments_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "outputId": "458446c3-61b4-40bc-b1bf-3573d213065c",
        "id": "37ebcZS6PFSD"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== departments_df ===\n",
            "root\n",
            " |-- company: string (nullable = true)\n",
            " |-- founded: long (nullable = true)\n",
            " |-- department: struct (nullable = true)\n",
            " |    |-- budget: long (nullable = true)\n",
            " |    |-- name: string (nullable = true)\n",
            " |    |-- teams: array (nullable = true)\n",
            " |    |    |-- element: struct (containsNull = true)\n",
            " |    |    |    |-- members: array (nullable = true)\n",
            " |    |    |    |    |-- element: struct (containsNull = true)\n",
            " |    |    |    |    |    |-- id: long (nullable = true)\n",
            " |    |    |    |    |    |-- name: string (nullable = true)\n",
            " |    |    |    |    |    |-- salary: long (nullable = true)\n",
            " |    |    |    |    |    |-- skills: array (nullable = true)\n",
            " |    |    |    |    |    |    |-- element: string (containsNull = true)\n",
            " |    |    |    |-- team_name: string (nullable = true)\n",
            "\n",
            "+--------+-------+----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+\n",
            "|company |founded|department                                                                                                                                                                                          |\n",
            "+--------+-------+----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+\n",
            "|TechNova|2010   |{1200000, Engineering, [{[{1, Alice, 95000, [Python, Django]}, {2, Bob, 98000, [Go, Kubernetes]}], Backend}, {[{3, Charlie, 92000, [React, TypeScript]}, {4, Diana, 90000, [Vue, CSS]}], Frontend}]}|\n",
            "|TechNova|2010   |{500000, Marketing, [{[{5, Eve, 70000, [SEO, Analytics]}], Digital}]}                                                                                                                               |\n",
            "+--------+-------+----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Rozpakowanie listy zespołów (teams) w każdym dziale\n",
        "# każdy dział (department) może mieć wiele \"teams\" -> kolejny explode\n",
        "teams_df = departments_df.select(\n",
        "    col(\"company\"),\n",
        "    col(\"founded\"),\n",
        "    col(\"department.name\").alias(\"department_name\"),\n",
        "    col(\"department.budget\").alias(\"department_budget\"),\n",
        "    explode(col(\"department.teams\")).alias(\"team\")\n",
        ")\n",
        "\n",
        "print(\"=== teams_df ===\")\n",
        "teams_df.printSchema()\n",
        "teams_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "outputId": "2daf2533-108e-4f89-a69d-6e4d78579aa9",
        "id": "jxysMy9NPFSE"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== teams_df ===\n",
            "root\n",
            " |-- company: string (nullable = true)\n",
            " |-- founded: long (nullable = true)\n",
            " |-- department_name: string (nullable = true)\n",
            " |-- department_budget: long (nullable = true)\n",
            " |-- team: struct (nullable = true)\n",
            " |    |-- members: array (nullable = true)\n",
            " |    |    |-- element: struct (containsNull = true)\n",
            " |    |    |    |-- id: long (nullable = true)\n",
            " |    |    |    |-- name: string (nullable = true)\n",
            " |    |    |    |-- salary: long (nullable = true)\n",
            " |    |    |    |-- skills: array (nullable = true)\n",
            " |    |    |    |    |-- element: string (containsNull = true)\n",
            " |    |-- team_name: string (nullable = true)\n",
            "\n",
            "+--------+-------+---------------+-----------------+-------------------------------------------------------------------------------------+\n",
            "|company |founded|department_name|department_budget|team                                                                                 |\n",
            "+--------+-------+---------------+-----------------+-------------------------------------------------------------------------------------+\n",
            "|TechNova|2010   |Engineering    |1200000          |{[{1, Alice, 95000, [Python, Django]}, {2, Bob, 98000, [Go, Kubernetes]}], Backend}  |\n",
            "|TechNova|2010   |Engineering    |1200000          |{[{3, Charlie, 92000, [React, TypeScript]}, {4, Diana, 90000, [Vue, CSS]}], Frontend}|\n",
            "|TechNova|2010   |Marketing      |500000           |{[{5, Eve, 70000, [SEO, Analytics]}], Digital}                                       |\n",
            "+--------+-------+---------------+-----------------+-------------------------------------------------------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# rozpakowanie listy członków (members) w każdym zespole\n",
        "# każdy \"team\" ma \"members\" -> kolejny explode\n",
        "\n",
        "members_df = teams_df.select(\n",
        "    col(\"company\"),\n",
        "    col(\"founded\"),\n",
        "    col(\"department_name\"),\n",
        "    col(\"department_budget\"),\n",
        "    col(\"team.team_name\"),\n",
        "    explode(col(\"team.members\")).alias(\"member\")\n",
        ")\n",
        "\n",
        "print(\"=== members_df ===\")\n",
        "members_df.printSchema()\n",
        "members_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "outputId": "04096fdb-34c3-4571-eab5-4086d84303de",
        "id": "nS7-2rFTPFSE"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== members_df ===\n",
            "root\n",
            " |-- company: string (nullable = true)\n",
            " |-- founded: long (nullable = true)\n",
            " |-- department_name: string (nullable = true)\n",
            " |-- department_budget: long (nullable = true)\n",
            " |-- team_name: string (nullable = true)\n",
            " |-- member: struct (nullable = true)\n",
            " |    |-- id: long (nullable = true)\n",
            " |    |-- name: string (nullable = true)\n",
            " |    |-- salary: long (nullable = true)\n",
            " |    |-- skills: array (nullable = true)\n",
            " |    |    |-- element: string (containsNull = true)\n",
            "\n",
            "+--------+-------+---------------+-----------------+---------+----------------------------------------+\n",
            "|company |founded|department_name|department_budget|team_name|member                                  |\n",
            "+--------+-------+---------------+-----------------+---------+----------------------------------------+\n",
            "|TechNova|2010   |Engineering    |1200000          |Backend  |{1, Alice, 95000, [Python, Django]}     |\n",
            "|TechNova|2010   |Engineering    |1200000          |Backend  |{2, Bob, 98000, [Go, Kubernetes]}       |\n",
            "|TechNova|2010   |Engineering    |1200000          |Frontend |{3, Charlie, 92000, [React, TypeScript]}|\n",
            "|TechNova|2010   |Engineering    |1200000          |Frontend |{4, Diana, 90000, [Vue, CSS]}           |\n",
            "|TechNova|2010   |Marketing      |500000           |Digital  |{5, Eve, 70000, [SEO, Analytics]}       |\n",
            "+--------+-------+---------------+-----------------+---------+----------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Rozpakowanie listy umiejętności (skills) dla każdego pracownika\n",
        "# explode skills w members– każdy element listy to jeden rekord\n",
        "skills_df = members_df.select(\n",
        "    col(\"company\"),\n",
        "    col(\"founded\"),\n",
        "    col(\"department_name\"),\n",
        "    col(\"department_budget\"),\n",
        "    col(\"team_name\"),\n",
        "    col(\"member.id\").alias(\"member_id\"),\n",
        "    col(\"member.name\").alias(\"member_name\"),\n",
        "    col(\"member.salary\").alias(\"member_salary\"),\n",
        "    explode(col(\"member.skills\")).alias(\"skill\")\n",
        ")\n",
        "\n",
        "print(\"=== skills_df (final spłaszczony) ===\")\n",
        "skills_df.printSchema()\n",
        "skills_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "outputId": "01ecdc75-2938-4b9f-9a99-29b137b034c9",
        "id": "6aisWKnVPFSE"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== skills_df (final spłaszczony) ===\n",
            "root\n",
            " |-- company: string (nullable = true)\n",
            " |-- founded: long (nullable = true)\n",
            " |-- department_name: string (nullable = true)\n",
            " |-- department_budget: long (nullable = true)\n",
            " |-- team_name: string (nullable = true)\n",
            " |-- member_id: long (nullable = true)\n",
            " |-- member_name: string (nullable = true)\n",
            " |-- member_salary: long (nullable = true)\n",
            " |-- skill: string (nullable = true)\n",
            "\n",
            "+--------+-------+---------------+-----------------+---------+---------+-----------+-------------+----------+\n",
            "|company |founded|department_name|department_budget|team_name|member_id|member_name|member_salary|skill     |\n",
            "+--------+-------+---------------+-----------------+---------+---------+-----------+-------------+----------+\n",
            "|TechNova|2010   |Engineering    |1200000          |Backend  |1        |Alice      |95000        |Python    |\n",
            "|TechNova|2010   |Engineering    |1200000          |Backend  |1        |Alice      |95000        |Django    |\n",
            "|TechNova|2010   |Engineering    |1200000          |Backend  |2        |Bob        |98000        |Go        |\n",
            "|TechNova|2010   |Engineering    |1200000          |Backend  |2        |Bob        |98000        |Kubernetes|\n",
            "|TechNova|2010   |Engineering    |1200000          |Frontend |3        |Charlie    |92000        |React     |\n",
            "|TechNova|2010   |Engineering    |1200000          |Frontend |3        |Charlie    |92000        |TypeScript|\n",
            "|TechNova|2010   |Engineering    |1200000          |Frontend |4        |Diana      |90000        |Vue       |\n",
            "|TechNova|2010   |Engineering    |1200000          |Frontend |4        |Diana      |90000        |CSS       |\n",
            "|TechNova|2010   |Marketing      |500000           |Digital  |5        |Eve        |70000        |SEO       |\n",
            "|TechNova|2010   |Marketing      |500000           |Digital  |5        |Eve        |70000        |Analytics |\n",
            "+--------+-------+---------------+-----------------+---------+---------+-----------+-------------+----------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Zapis spłaszczonego wyniku\n",
        "\n",
        "# Do CSV (1 plik)\n",
        "skills_df.coalesce(1).write.mode(\"overwrite\").option(\"header\", \"true\").csv(\"/content/complex_output_csv\")\n",
        "\n",
        "# Do Parquet\n",
        "skills_df.write.mode(\"overwrite\").parquet(\"/content/complex_output_parquet\")\n",
        "\n",
        "# Sprawdź pliki\n",
        "!ls /content/complex_output_csv\n",
        "!ls /content/complex_output_parquet"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "outputId": "e7664fbe-f9af-4dd0-c000-b293f158432c",
        "id": "wKghNsNaPFSE"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "part-00000-0450400a-3a11-47d8-a4f5-9c51304b7a97-c000.csv  _SUCCESS\n",
            "part-00000-2fc8b458-d68e-4550-aaac-266a7ec68926-c000.snappy.parquet  _SUCCESS\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 3 - Analiza JSON w Python"
      ],
      "metadata": {
        "id": "DkzOu1uYWeKO"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "# JSON wejściowy\n",
        "data1 = {\n",
        "    \"id\": 1,\n",
        "    \"name\": \"Alice\",\n",
        "    \"skills\": [\"Python\", \"Django\", \"Pandas\"]\n",
        "}\n",
        "\n",
        "# 1. Spłaszczenie JSON\n",
        "df1 = pd.json_normalize(data1)\n",
        "\n",
        "print(\"Po json_normalize:\")\n",
        "print(df1)\n",
        "\n",
        "# 2a. Zapisanie listy skills w wierszah\n",
        "#explode → każdy skill w osobnym wierszu\n",
        "df1_exploded = df1.explode(\"skills\")\n",
        "#wyświetlenie calości\n",
        "print(\"\\nPo explode:\")\n",
        "print(df1_exploded)\n",
        "\n",
        "# 2b. rozdzielenie listy skills na kolumny skill_1, skill_2, ...\n",
        "#Utworzenie obiektu dataframe z trzema kolumnami\n",
        "skills_df1 = pd.DataFrame(df1[\"skills\"].to_list(), columns=[\"skill_1\",\"skill_2\",\"skill_3\"])\n",
        "#połącznie dwóch dataframe po kolumnach (axois=1)\n",
        "df1_cols = pd.concat([df1.drop(columns=[\"skills\"]), skills_df1], axis=1)\n",
        "#wyświetlenie całości\n",
        "print(\"\\nRozdzielone na kolumny:\")\n",
        "print(df1_cols)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "RPi76PfPMCLw",
        "outputId": "2c180e0b-83b6-491d-8c32-67b77b04970c"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "Po json_normalize:\n",
            "   id   name                    skills\n",
            "0   1  Alice  [Python, Django, Pandas]\n",
            "\n",
            "Po explode:\n",
            "   id   name  skills\n",
            "0   1  Alice  Python\n",
            "0   1  Alice  Django\n",
            "0   1  Alice  Pandas\n",
            "\n",
            "Rozdzielone na kolumny:\n",
            "   id   name skill_1 skill_2 skill_3\n",
            "0   1  Alice  Python  Django  Pandas\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 3 - Analiza JSON w Spark"
      ],
      "metadata": {
        "id": "2D1ldT62QGP6"
      }
    },
    {
      "cell_type": "code",
      "execution_count": null,
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "outputId": "36a5e825-043d-434a-f9ca-88809fc3e247",
        "id": "JsDK84B1Qir-"
      },
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "Requirement already satisfied: pyspark in /usr/local/lib/python3.12/dist-packages (4.0.1)\n",
            "Requirement already satisfied: py4j==0.10.9.9 in /usr/local/lib/python3.12/dist-packages (from pyspark) (0.10.9.9)\n"
          ]
        }
      ],
      "source": [
        "# --- Instalacja pyspark ---\n",
        "!pip install pyspark"
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "#Wczytanie blibliotek i otwarcie sesji w Sparku\n",
        "# ---   Import bibliotek ---\n",
        "from pyspark.sql import SparkSession\n",
        "from pyspark.sql.functions import explode, col\n",
        "\n",
        "# ---   Tworzymy sesję Spark ---\n",
        "spark = SparkSession.builder.appName(\"JSON\").getOrCreate()\n"
      ],
      "metadata": {
        "id": "LHzBibKGQir_"
      },
      "execution_count": null,
      "outputs": []
    },
    {
      "cell_type": "code",
      "source": [
        "#DataFrame bezpośrednio z obiektu Python (dict)\n",
        "# obiekt dict w Python\n",
        "data1 = {\n",
        "    \"id\": 1,\n",
        "    \"name\": \"Alice\",\n",
        "    \"skills\": [\"Python\", \"Django\", \"Pandas\"]\n",
        "}\n",
        "\n",
        "# Spark wymaga listy rekordów, więc dajemy listę z jednym słownikiem\n",
        "df = spark.createDataFrame([data1])\n",
        "print(\"=== Struktura DataFrame ===\")\n",
        "df.printSchema()\n",
        "df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "tC1LqWKKRAMh",
        "outputId": "38d6216a-1cbc-4a0c-dc87-26f598f03d55"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== Struktura DataFrame ===\n",
            "root\n",
            " |-- id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- skills: array (nullable = true)\n",
            " |    |-- element: string (containsNull = true)\n",
            "\n",
            "+---+-----+------------------------+\n",
            "|id |name |skills                  |\n",
            "+---+-----+------------------------+\n",
            "|1  |Alice|[Python, Django, Pandas]|\n",
            "+---+-----+------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "Spłaszczenie struktury na wiersze - sposób 1"
      ],
      "metadata": {
        "id": "6SkaAjUISm0p"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "#Spłaszczanie listy skills (explode)\n",
        "flat_df = df.select(\n",
        "    col(\"id\"),\n",
        "    col(\"name\"),\n",
        "    explode(col(\"skills\")).alias(\"skill\")\n",
        ")\n",
        "\n",
        "# explode(col(\"skills\")) — „rozszerza” listę umiejętności: każdy element listy staje się osobnym wierszem.\n",
        "# .alias(\"skill\") — zmienia nazwę kolumny z skills na skill.\n",
        "\n",
        "print(\"=== Spłaszczony DataFrame ===\")\n",
        "flat_df.printSchema()\n",
        "flat_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "POtq6baWRczR",
        "outputId": "421f07d3-7e53-43ee-81ef-d7c2a80fa05f"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== Spłaszczony DataFrame ===\n",
            "root\n",
            " |-- id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- skill: string (nullable = true)\n",
            "\n",
            "+---+-----+------+\n",
            "|id |name |skill |\n",
            "+---+-----+------+\n",
            "|1  |Alice|Python|\n",
            "|1  |Alice|Django|\n",
            "|1  |Alice|Pandas|\n",
            "+---+-----+------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "Spłaszczenie struktury na kolumny - sposób 2"
      ],
      "metadata": {
        "id": "iVC580TESwx-"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "# Wybieranie poszczególnych elementów listy jako kolumn\n",
        "# W Spark możesz się odwoływać do elementów tablicy (array) po indeksie, np. skills[0], skills[1], skills[2].\n",
        "flat_df = df.select(\n",
        "    col(\"id\"),\n",
        "    col(\"name\"),\n",
        "    col(\"skills\")[0].alias(\"skill_1\"),\n",
        "    col(\"skills\")[1].alias(\"skill_2\"),\n",
        "    col(\"skills\")[2].alias(\"skill_3\")\n",
        ")\n",
        "\n",
        "print(\"=== DataFrame z kolumnami skill_1, skill_2, skill_3 ===\")\n",
        "flat_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "djeby7tETOum",
        "outputId": "5a803402-455c-49ca-ba73-6b4675242d39"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== DataFrame z kolumnami skill_1, skill_2, skill_3 ===\n",
            "+---+-----+-------+-------+-------+\n",
            "|id |name |skill_1|skill_2|skill_3|\n",
            "+---+-----+-------+-------+-------+\n",
            "|1  |Alice|Python |Django |Pandas |\n",
            "+---+-----+-------+-------+-------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# Dynamiczna budowa kolumn\n",
        "from pyspark.sql.functions import size\n",
        "\n",
        "# liczba elementów w tablicy skills\n",
        "n_skills = df.select(size(col(\"skills\"))).first()[0]\n",
        "print(f\"Liczba umiejętności: {n_skills}\")\n",
        "\n",
        "# dynamiczne tworzenie kolumn\n",
        "columns = [col(\"id\"), col(\"name\")] + [\n",
        "    col(\"skills\")[i].alias(f\"skill_{i+1}\") for i in range(n_skills)\n",
        "]\n",
        "\n",
        "flat_dynamic_df = df.select(*columns)\n",
        "flat_dynamic_df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "iScSSrNFTY6v",
        "outputId": "07e9d956-50fc-4590-8123-aefaecf2a295"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "Liczba umiejętności: 3\n",
            "+---+-----+-------+-------+-------+\n",
            "|id |name |skill_1|skill_2|skill_3|\n",
            "+---+-----+-------+-------+-------+\n",
            "|1  |Alice|Python |Django |Pandas |\n",
            "+---+-----+-------+-------+-------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 4 - Analiza JSON w Python"
      ],
      "metadata": {
        "id": "OAJn9w1KYoUb"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "# JSON wejściowy\n",
        "data2 = {\n",
        "    \"project\": \"Alpha\",\n",
        "    \"members\": [\n",
        "        {\"name\": \"Alice\", \"roles\": [\"Backend\", \"DevOps\"]},\n",
        "        {\"name\": \"Bob\",   \"roles\": [\"Frontend\"]},\n",
        "        {\"name\": \"Charlie\", \"roles\": [\"QA\", \"Support\", \"Automation\"]}\n",
        "    ]\n",
        "}\n",
        "\n",
        "# 1. json_normalize\n",
        "df2 = pd.json_normalize(\n",
        "    data2,\n",
        "    record_path=\"members\",\n",
        "    meta=\"project\"\n",
        ")\n",
        "print(\"\\nPo json_normalize:\")\n",
        "print(df2)\n",
        "\n",
        "# 2a. explode roles\n",
        "df2_exploded = df2.explode(\"roles\")\n",
        "print(\"\\nPo explode:\")\n",
        "print(df2_exploded)\n",
        "\n",
        "# 2b. wariant 1 - rozdzielenie listy roles na kolumny bez podawania nazw kolumn\n",
        "roles_df2 = pd.DataFrame(df2[\"roles\"].to_list())\n",
        "df2_cols = pd.concat([df2.drop(columns=[\"roles\"]), roles_df2], axis=1)\n",
        "print(\"\\nRozdzielone na kolumny:\")\n",
        "print(df2_cols)\n",
        "\n",
        "#2b. wariant 2 - rozdzielenie listy roles z podaniem nazw kolumn\n",
        "# ustalenie maksymalnej liczby ról\n",
        "max_roles = df2[\"roles\"].apply(len).max()\n",
        "\n",
        "# stworzenie DataFrame z listy roles + nazwy kolumn rola_1, rola_2, rola_3\n",
        "roles_df2 = pd.DataFrame(\n",
        "    df2[\"roles\"].to_list(),\n",
        "    columns=[f\"rola_{i+1}\" for i in range(max_roles)]\n",
        ")\n",
        "\n",
        "# połączenie z resztą danych\n",
        "df2_cols = pd.concat([df2.drop(columns=[\"roles\"]), roles_df2], axis=1)\n",
        "\n",
        "print(\"\\nRozdzielone na kolumny:\")\n",
        "print(df2_cols)\n"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "Tl3S-i51WHda",
        "outputId": "88fbd3b5-7105-4ff7-b6ef-1cbf3517772b",
        "collapsed": true
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "Po json_normalize:\n",
            "      name                      roles project\n",
            "0    Alice          [Backend, DevOps]   Alpha\n",
            "1      Bob                 [Frontend]   Alpha\n",
            "2  Charlie  [QA, Support, Automation]   Alpha\n",
            "\n",
            "Po explode:\n",
            "      name       roles project\n",
            "0    Alice     Backend   Alpha\n",
            "0    Alice      DevOps   Alpha\n",
            "1      Bob    Frontend   Alpha\n",
            "2  Charlie          QA   Alpha\n",
            "2  Charlie     Support   Alpha\n",
            "2  Charlie  Automation   Alpha\n",
            "\n",
            "Rozdzielone na kolumny:\n",
            "      name project         0        1           2\n",
            "0    Alice   Alpha   Backend   DevOps        None\n",
            "1      Bob   Alpha  Frontend     None        None\n",
            "2  Charlie   Alpha        QA  Support  Automation\n",
            "\n",
            "Rozdzielone na kolumny:\n",
            "      name project    rola_1   rola_2      rola_3\n",
            "0    Alice   Alpha   Backend   DevOps        None\n",
            "1      Bob   Alpha  Frontend     None        None\n",
            "2  Charlie   Alpha        QA  Support  Automation\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 4 - Analiza JSON w Spark"
      ],
      "metadata": {
        "id": "HQapUoLgVAow"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "#Wczytanie blibliotek i otwarcie sesji w Sparku\n",
        "# ---   Import bibliotek ---\n",
        "from pyspark.sql import SparkSession\n",
        "from pyspark.sql.functions import explode, col\n",
        "\n",
        "# ---   Tworzymy sesję Spark ---\n",
        "spark = SparkSession.builder.appName(\"JSON\").getOrCreate()\n"
      ],
      "metadata": {
        "id": "76tobKEvVVoi"
      },
      "execution_count": null,
      "outputs": []
    },
    {
      "cell_type": "code",
      "source": [
        "from pyspark.sql.types import StructType, StructField, StringType, ArrayType\n",
        "\n",
        "#JSON wejściowy\n",
        "data2 = {\n",
        "    \"project\": \"Alpha\",\n",
        "    \"members\": [\n",
        "        {\"name\": \"Alice\", \"roles\": [\"Backend\", \"DevOps\"]},\n",
        "        {\"name\": \"Bob\",   \"roles\": [\"Frontend\"]},\n",
        "        {\"name\": \"Charlie\", \"roles\": [\"QA\", \"Support\", \"Automation\"]}\n",
        "    ]\n",
        "}\n",
        "\n",
        "#Deklaracja schematu (czyli opis struktury JSON-a)\n",
        "# Każdy element members to obiekt z name + roles\n",
        "member_schema = StructType([\n",
        "    StructField(\"name\", StringType(), True),\n",
        "    StructField(\"roles\", ArrayType(StringType()), True)\n",
        "])\n",
        "\n",
        "# Cały plik ma project + listę members\n",
        "schema = StructType([\n",
        "    StructField(\"project\", StringType(), True),\n",
        "    StructField(\"members\", ArrayType(member_schema), True)\n",
        "])\n",
        "\n",
        "# Wczytanie obiektu Python do DataFrame z tym schematem\n",
        "#Utworzenie DataFrame z obiektu data2\n",
        "import json\n",
        "\n",
        "# Zamiana dict -> JSON string\n",
        "json_str = json.dumps(data2)\n",
        "\n",
        "# Utworzenie RDD ze stringiem JSON\n",
        "rdd = spark.sparkContext.parallelize([json_str])\n",
        "\n",
        "# Wczytanie JSON-a przez Spark z ustalonym schematem\n",
        "df = spark.read.schema(schema).json(rdd)\n",
        "\n",
        "# Wyświetlenie wyniku\n",
        "print(\"=== Struktura DataFrame ===\")\n",
        "df.printSchema()\n",
        "df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "fmLyCuzQVC8U",
        "outputId": "07614eaa-2249-4729-93fa-a3406171d40b"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== Struktura DataFrame ===\n",
            "root\n",
            " |-- project: string (nullable = true)\n",
            " |-- members: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- name: string (nullable = true)\n",
            " |    |    |-- roles: array (nullable = true)\n",
            " |    |    |    |-- element: string (containsNull = true)\n",
            "\n",
            "+-------+-------------------------------------------------------------------------------------+\n",
            "|project|members                                                                              |\n",
            "+-------+-------------------------------------------------------------------------------------+\n",
            "|Alpha  |[{Alice, [Backend, DevOps]}, {Bob, [Frontend]}, {Charlie, [QA, Support, Automation]}]|\n",
            "+-------+-------------------------------------------------------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# zapisanie JSON do pliku.json i przeczytanie z pliku.json do dataframe\n",
        "# do Spark za pomocą funkcji \"multiline\"\n",
        "import json\n",
        "data2 = {\n",
        "    \"project\": \"Alpha\",\n",
        "    \"members\": [\n",
        "        {\"name\": \"Alice\", \"roles\": [\"Backend\", \"DevOps\"]},\n",
        "        {\"name\": \"Bob\", \"roles\": [\"Frontend\"]},\n",
        "        {\"name\": \"Charlie\", \"roles\": [\"QA\", \"Support\", \"Automation\"]}\n",
        "    ]\n",
        "}\n",
        "\n",
        "# zapisujemy JSON do pliku\n",
        "with open(\"/content/data2.json\", \"w\") as f:\n",
        "    json.dump(data2, f, indent=4)\n",
        "\n",
        "# wczytujemy w Spark\n",
        "df = spark.read.option(\"multiline\", \"true\").json(\"/content/data2.json\")\n",
        "df.printSchema()\n",
        "df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "SwbLP3npXKPT",
        "outputId": "45153266-4abc-4468-9dee-a17f94066b9c",
        "collapsed": true
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "root\n",
            " |-- members: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- name: string (nullable = true)\n",
            " |    |    |-- roles: array (nullable = true)\n",
            " |    |    |    |-- element: string (containsNull = true)\n",
            " |-- project: string (nullable = true)\n",
            "\n",
            "+-------------------------------------------------------------------------------------+-------+\n",
            "|members                                                                              |project|\n",
            "+-------------------------------------------------------------------------------------+-------+\n",
            "|[{Alice, [Backend, DevOps]}, {Bob, [Frontend]}, {Charlie, [QA, Support, Automation]}]|Alpha  |\n",
            "+-------------------------------------------------------------------------------------+-------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "Spłaszczenie struktury na wiersze - sposób 1"
      ],
      "metadata": {
        "id": "HhZGekt5-o31"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "\n",
        "# Proces spłaszczenia struktury Data Frame\n",
        "# Wersja 1: Rozszerzenie po wierszach (pionowo)\n",
        "from pyspark.sql import functions as F\n",
        "\n",
        "\n",
        "# KROK 1: Explode members\n",
        "df1 = df.withColumn(\"member\", F.explode(\"members\"))\n",
        "\n",
        "print(\"\\n=== KROK 1: Po explode('members') ===\")\n",
        "df1.printSchema()\n",
        "df1.show(truncate=False)\n"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "8--V2rGyVWpB",
        "outputId": "3c773db3-9c12-4fa5-9139-648fb02765b4"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "=== KROK 1: Po explode('members') ===\n",
            "root\n",
            " |-- members: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- name: string (nullable = true)\n",
            " |    |    |-- roles: array (nullable = true)\n",
            " |    |    |    |-- element: string (containsNull = true)\n",
            " |-- project: string (nullable = true)\n",
            " |-- member: struct (nullable = true)\n",
            " |    |-- name: string (nullable = true)\n",
            " |    |-- roles: array (nullable = true)\n",
            " |    |    |-- element: string (containsNull = true)\n",
            "\n",
            "+-------------------------------------------------------------------------------------+-------+------------------------------------+\n",
            "|members                                                                              |project|member                              |\n",
            "+-------------------------------------------------------------------------------------+-------+------------------------------------+\n",
            "|[{Alice, [Backend, DevOps]}, {Bob, [Frontend]}, {Charlie, [QA, Support, Automation]}]|Alpha  |{Alice, [Backend, DevOps]}          |\n",
            "|[{Alice, [Backend, DevOps]}, {Bob, [Frontend]}, {Charlie, [QA, Support, Automation]}]|Alpha  |{Bob, [Frontend]}                   |\n",
            "|[{Alice, [Backend, DevOps]}, {Bob, [Frontend]}, {Charlie, [QA, Support, Automation]}]|Alpha  |{Charlie, [QA, Support, Automation]}|\n",
            "+-------------------------------------------------------------------------------------+-------+------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# KROK 2: Rozpakowanie pól struktury member\n",
        "df2 = df1.select(\n",
        "    \"project\",\n",
        "    F.col(\"member.name\").alias(\"member_name\"),\n",
        "    F.col(\"member.roles\").alias(\"roles\")\n",
        ")\n",
        "\n",
        "print(\"\\n=== KROK 2: Po wyciągnięciu member.name i member.roles ===\")\n",
        "df2.printSchema()\n",
        "df2.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "cjnwnW0t80m4",
        "outputId": "06db8282-0431-4306-bdfe-b441a9bbfd32"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "=== KROK 2: Po wyciągnięciu member.name i member.roles ===\n",
            "root\n",
            " |-- project: string (nullable = true)\n",
            " |-- member_name: string (nullable = true)\n",
            " |-- roles: array (nullable = true)\n",
            " |    |-- element: string (containsNull = true)\n",
            "\n",
            "+-------+-----------+-------------------------+\n",
            "|project|member_name|roles                    |\n",
            "+-------+-----------+-------------------------+\n",
            "|Alpha  |Alice      |[Backend, DevOps]        |\n",
            "|Alpha  |Bob        |[Frontend]               |\n",
            "|Alpha  |Charlie    |[QA, Support, Automation]|\n",
            "+-------+-----------+-------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# KROK 3: Explode roles\n",
        "df3 = df2.withColumn(\"role\", F.explode(\"roles\"))\n",
        "\n",
        "print(\"\\n=== KROK 3: Po explode('roles') ===\")\n",
        "df3.printSchema()\n",
        "df3.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "ArDvPDd8879w",
        "outputId": "2759e02f-7297-4d8c-835d-6d6f2536fbf2"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "=== KROK 3: Po explode('roles') ===\n",
            "root\n",
            " |-- project: string (nullable = true)\n",
            " |-- member_name: string (nullable = true)\n",
            " |-- roles: array (nullable = true)\n",
            " |    |-- element: string (containsNull = true)\n",
            " |-- role: string (nullable = true)\n",
            "\n",
            "+-------+-----------+-------------------------+----------+\n",
            "|project|member_name|roles                    |role      |\n",
            "+-------+-----------+-------------------------+----------+\n",
            "|Alpha  |Alice      |[Backend, DevOps]        |Backend   |\n",
            "|Alpha  |Alice      |[Backend, DevOps]        |DevOps    |\n",
            "|Alpha  |Bob        |[Frontend]               |Frontend  |\n",
            "|Alpha  |Charlie    |[QA, Support, Automation]|QA        |\n",
            "|Alpha  |Charlie    |[QA, Support, Automation]|Support   |\n",
            "|Alpha  |Charlie    |[QA, Support, Automation]|Automation|\n",
            "+-------+-----------+-------------------------+----------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# KROK 4: Finalne spłaszczenie\n",
        "df_flat = df3.select(\"project\", \"member_name\", \"role\")\n",
        "\n",
        "print(\"\\n=== KROK 4: Wynik końcowy (płaski DataFrame) ===\")\n",
        "df_flat.printSchema()\n",
        "df_flat.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "50jWWUqw9D8j",
        "outputId": "ba8eeec9-f038-451b-9430-f6377f725fb8"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "=== KROK 4: Wynik końcowy (płaski DataFrame) ===\n",
            "root\n",
            " |-- project: string (nullable = true)\n",
            " |-- member_name: string (nullable = true)\n",
            " |-- role: string (nullable = true)\n",
            "\n",
            "+-------+-----------+----------+\n",
            "|project|member_name|role      |\n",
            "+-------+-----------+----------+\n",
            "|Alpha  |Alice      |Backend   |\n",
            "|Alpha  |Alice      |DevOps    |\n",
            "|Alpha  |Bob        |Frontend  |\n",
            "|Alpha  |Charlie    |QA        |\n",
            "|Alpha  |Charlie    |Support   |\n",
            "|Alpha  |Charlie    |Automation|\n",
            "+-------+-----------+----------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "Spłaszczenie struktury na kolumny - sposób 2"
      ],
      "metadata": {
        "id": "SNWo42DL-stK"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "#wyświetlenie wyjściowego obiektu data frame \"df\"\n",
        "print(\"=== KROK 0: Dane wejściowe (oryginalny df) ===\")\n",
        "df.printSchema()\n",
        "df.show(truncate=False)\n",
        "\n",
        "# KROK 1: Explode members -> 1 wiersz na członka\n",
        "df_members = df.withColumn(\"member\", F.explode(\"members\")) \\\n",
        "               .select(\"project\", F.col(\"member.name\").alias(\"member_name\"), F.col(\"member.roles\").alias(\"roles\"))\n",
        "\n",
        "print(\"\\n=== KROK 1: Po explode('members') — 1 wiersz na członka ===\")\n",
        "df_members.printSchema()\n",
        "df_members.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "KT7EH4OS-xeu",
        "outputId": "73ae0c8d-0fc5-4d84-e776-36f1c5f09f9c"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== KROK 0: Dane wejściowe (oryginalny df) ===\n",
            "root\n",
            " |-- members: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- name: string (nullable = true)\n",
            " |    |    |-- roles: array (nullable = true)\n",
            " |    |    |    |-- element: string (containsNull = true)\n",
            " |-- project: string (nullable = true)\n",
            "\n",
            "+-------------------------------------------------------------------------------------+-------+\n",
            "|members                                                                              |project|\n",
            "+-------------------------------------------------------------------------------------+-------+\n",
            "|[{Alice, [Backend, DevOps]}, {Bob, [Frontend]}, {Charlie, [QA, Support, Automation]}]|Alpha  |\n",
            "+-------------------------------------------------------------------------------------+-------+\n",
            "\n",
            "\n",
            "=== KROK 1: Po explode('members') — 1 wiersz na członka ===\n",
            "root\n",
            " |-- project: string (nullable = true)\n",
            " |-- member_name: string (nullable = true)\n",
            " |-- roles: array (nullable = true)\n",
            " |    |-- element: string (containsNull = true)\n",
            "\n",
            "+-------+-----------+-------------------------+\n",
            "|project|member_name|roles                    |\n",
            "+-------+-----------+-------------------------+\n",
            "|Alpha  |Alice      |[Backend, DevOps]        |\n",
            "|Alpha  |Bob        |[Frontend]               |\n",
            "|Alpha  |Charlie    |[QA, Support, Automation]|\n",
            "+-------+-----------+-------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "from pyspark.sql import functions as F\n",
        "from pyspark.sql.functions import col, size\n",
        "\n",
        "# KROK 2: maksymalna liczba ról\n",
        "max_roles = df_members.select(F.max(size(col(\"roles\"))).alias(\"max_roles\")).first()[\"max_roles\"]\n",
        "print(f\"\\n=== KROK 2: Maksymalna liczba ról = {max_roles} ===\")\n",
        "\n",
        "# KROK 3: Dynamiczne tworzenie kolumn role_1..role_N z try_element_at\n",
        "role_cols = [\n",
        "    F.expr(f\"try_element_at(roles, {i+1})\").alias(f\"role_{i+1}\")  # i+1 bo indeks 1-based\n",
        "    for i in range(max_roles)\n",
        "]\n",
        "\n",
        "# Tworzymy finalny DataFrame\n",
        "df_roles_expanded = df_members.select(\"project\", \"member_name\", *role_cols)\n",
        "\n",
        "print(\"\\n=== KROK 3: Po rozwinięciu kolumn roles -> role_1..role_N ===\")\n",
        "df_roles_expanded.printSchema()\n",
        "df_roles_expanded.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "7EqgMsRo_NPx",
        "outputId": "f4e50696-f8df-4e6e-b39c-ada825f53eb8",
        "collapsed": true
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "=== KROK 2: Maksymalna liczba ról = 3 ===\n",
            "\n",
            "=== KROK 3: Po rozwinięciu kolumn roles -> role_1..role_N ===\n",
            "root\n",
            " |-- project: string (nullable = true)\n",
            " |-- member_name: string (nullable = true)\n",
            " |-- role_1: string (nullable = true)\n",
            " |-- role_2: string (nullable = true)\n",
            " |-- role_3: string (nullable = true)\n",
            "\n",
            "+-------+-----------+--------+-------+----------+\n",
            "|project|member_name|role_1  |role_2 |role_3    |\n",
            "+-------+-----------+--------+-------+----------+\n",
            "|Alpha  |Alice      |Backend |DevOps |NULL      |\n",
            "|Alpha  |Bob        |Frontend|NULL   |NULL      |\n",
            "|Alpha  |Charlie    |QA      |Support|Automation|\n",
            "+-------+-----------+--------+-------+----------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 5 - Analiza JSON w Python"
      ],
      "metadata": {
        "id": "D3KnJR4rbA67"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "import pandas as pd\n",
        "\n",
        "# wczytanie JSON jako obiekt dict do Python\n",
        "data4 = {\n",
        "    \"id\": 10,\n",
        "    \"tags\": [\n",
        "        [\"python\", \"ai\"],\n",
        "        [\"cloud\", \"devops\"],\n",
        "        [\"data\", \"analytics\", \"sql\"]\n",
        "    ]\n",
        "}\n",
        "\n",
        "#Wyświetlenie JSON w postaci obiektu typu dict o nazwie \"data\"\n",
        "print(\"==== CAŁY JSON ====\")\n",
        "print(json.dumps(data4, indent=4, ensure_ascii=False))\n",
        "\n",
        "# 1. json_normalize\n",
        "df4 = pd.json_normalize(data4)\n",
        "print(\"\\nPo json_normalize:\")\n",
        "print(df4)\n",
        "\n",
        "# 2. explode pierwszy poziom\n",
        "df4 = df4.explode(\"tags\")\n",
        "print(\"\\nPo pierwszym explode:\")\n",
        "print(df4)\n",
        "\n",
        "# 3. explode drugi poziom\n",
        "df4 = df4.explode(\"tags\")\n",
        "print(\"\\nPo drugim explode (każdy tag w osobnym wierszu):\")\n",
        "print(df4)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "collapsed": true,
        "id": "ge_WWkUIbEXT",
        "outputId": "6257c4d0-fbbd-4127-b595-b7a480e8af6d"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "==== CAŁY JSON ====\n",
            "{\n",
            "    \"id\": 10,\n",
            "    \"tags\": [\n",
            "        [\n",
            "            \"python\",\n",
            "            \"ai\"\n",
            "        ],\n",
            "        [\n",
            "            \"cloud\",\n",
            "            \"devops\"\n",
            "        ],\n",
            "        [\n",
            "            \"data\",\n",
            "            \"analytics\",\n",
            "            \"sql\"\n",
            "        ]\n",
            "    ]\n",
            "}\n",
            "\n",
            "Po json_normalize:\n",
            "   id                                               tags\n",
            "0  10  [[python, ai], [cloud, devops], [data, analyti...\n",
            "\n",
            "Po pierwszym explode:\n",
            "   id                    tags\n",
            "0  10            [python, ai]\n",
            "0  10         [cloud, devops]\n",
            "0  10  [data, analytics, sql]\n",
            "\n",
            "Po drugim explode (każdy tag w osobnym wierszu):\n",
            "   id       tags\n",
            "0  10     python\n",
            "0  10         ai\n",
            "0  10      cloud\n",
            "0  10     devops\n",
            "0  10       data\n",
            "0  10  analytics\n",
            "0  10        sql\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 5 - Analiza JSON w Spark"
      ],
      "metadata": {
        "id": "XKPKM9PrTgUk"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "# wczytanie JSON jako obiekt dict do Python\n",
        "data4 = {\n",
        "    \"id\": 10,\n",
        "    \"tags\": [\n",
        "        [\"python\", \"ai\"],\n",
        "        [\"cloud\", \"devops\"],\n",
        "        [\"data\", \"analytics\", \"sql\"]\n",
        "    ]\n",
        "}\n",
        "\n",
        "# Odpalenie sesji w Spark i stworzenie obiektu data frame\n",
        "from pyspark.sql import SparkSession\n",
        "from pyspark.sql.functions import col, size, element_at, explode, posexplode\n",
        "\n",
        "spark = SparkSession.builder.getOrCreate()\n",
        "\n",
        "# 1. Tworzymy DataFrame bezpośrednio z obiektu Python\n",
        "import json\n",
        "rdd = spark.sparkContext.parallelize([json.dumps(data4)])\n",
        "df = spark.read.json(rdd)\n",
        "\n",
        "print(\"=== KROK 0: Oryginalny df ===\")\n",
        "df.printSchema()\n",
        "df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "aYfYoQxCTipf",
        "outputId": "078fc515-de0c-43a7-dac3-9625d98c6670"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "=== KROK 0: Oryginalny df ===\n",
            "root\n",
            " |-- id: long (nullable = true)\n",
            " |-- tags: array (nullable = true)\n",
            " |    |-- element: array (containsNull = true)\n",
            " |    |    |-- element: string (containsNull = true)\n",
            "\n",
            "+---+-------------------------------------------------------+\n",
            "|id |tags                                                   |\n",
            "+---+-------------------------------------------------------+\n",
            "|10 |[[python, ai], [cloud, devops], [data, analytics, sql]]|\n",
            "+---+-------------------------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# 2. Explode tags -> każdy pod-element listy tags jako osobny wiersz\n",
        "df_tags = df.withColumn(\"tag_list\", explode(col(\"tags\"))).select(\"id\", \"tag_list\")\n",
        "\n",
        "print(\"\\n=== KROK 1: Po explode tags ===\")\n",
        "df_tags.printSchema()\n",
        "df_tags.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "lt4-QZP7T0ut",
        "outputId": "1b268fc0-e6dd-4a4f-8aab-1d4128f55da3"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "=== KROK 1: Po explode tags ===\n",
            "root\n",
            " |-- id: long (nullable = true)\n",
            " |-- tag_list: array (nullable = true)\n",
            " |    |-- element: string (containsNull = true)\n",
            "\n",
            "+---+----------------------+\n",
            "|id |tag_list              |\n",
            "+---+----------------------+\n",
            "|10 |[python, ai]          |\n",
            "|10 |[cloud, devops]       |\n",
            "|10 |[data, analytics, sql]|\n",
            "+---+----------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# 3. Explode elementów w każdej pod-tablicy -> 1 wiersz na każdy tag\n",
        "df_flat = df_tags.withColumn(\"tag\", explode(col(\"tag_list\"))).select(\"id\", \"tag\")\n",
        "\n",
        "print(\"\\n=== KROK 3: Po spłaszczeniu po wierszach (każdy tag w osobnym wierszu) ===\")\n",
        "df_flat.printSchema()\n",
        "df_flat.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "fLGkJ2DlT5Dz",
        "outputId": "7bf52131-e9ab-4356-9843-82c6a6591767"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "=== KROK 3: Po spłaszczeniu po wierszach (każdy tag w osobnym wierszu) ===\n",
            "root\n",
            " |-- id: long (nullable = true)\n",
            " |-- tag: string (nullable = true)\n",
            "\n",
            "+---+---------+\n",
            "|id |tag      |\n",
            "+---+---------+\n",
            "|10 |python   |\n",
            "|10 |ai       |\n",
            "|10 |cloud    |\n",
            "|10 |devops   |\n",
            "|10 |data     |\n",
            "|10 |analytics|\n",
            "|10 |sql      |\n",
            "+---+---------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 6 - Analiza JSON w Python"
      ],
      "metadata": {
        "id": "Aar292PNbVoK"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "import pandas as pd\n",
        "from pandas import json_normalize\n",
        "\n",
        "# ---- 0. dane wejściowe ----\n",
        "data5 = {\n",
        "    \"id\": 1,\n",
        "    \"attributes\": [\n",
        "        \"fast\",\n",
        "        {\"type\": \"color\", \"value\": \"red\"},\n",
        "        \"reliable\",\n",
        "        {\"type\": \"size\", \"value\": \"large\"}\n",
        "    ]\n",
        "}\n",
        "\n",
        "#Wyświetlenie JSON w postaci obiektu typu dict o nazwie \"data\"\n",
        "print(\"==== CAŁY JSON ====\")\n",
        "print(json.dumps(data5, indent=4, ensure_ascii=False))\n",
        "\n",
        "# 1. szybkie json_normalize żeby dostać DataFrame z kolumną attributes ----\n",
        "df5 = json_normalize(data5)\n",
        "\n",
        "# W tym momencie df5 wygląda mniej więcej tak:\n",
        "#    id                                         attributes\n",
        "# 0   1  [fast, {'type': 'color', 'value': 'red'}, reliable, {'type': 'size', 'value': 'large'}]\n",
        "\n",
        "# 2. explode: każdy element listy -> osobny wiersz ----\n",
        "df5_exploded = df5.explode(\"attributes\").reset_index(drop=True)\n",
        "# Teraz mamy:\n",
        "#    id                          attributes\n",
        "# 0   1                                fast\n",
        "# 1   1   {'type': 'color', 'value': 'red'}\n",
        "# 2   1                            reliable\n",
        "# 3   1  {'type': 'size', 'value': 'large'}\n",
        "\n",
        "#  3. funkcja pomocnicza: rozbij element - dict -> kolumny, string -> {'value': string} ----\n",
        "def split_attr(elem):\n",
        "    \"\"\"Jeśli elem jest dict -> zwraca pd.Series jako parę key: value.\n",
        "       Jeśli elem jest string/number -> zwraca pd.Series({'value': elem}).\"\"\"\n",
        "    if isinstance(elem, dict):\n",
        "        return pd.Series(elem)\n",
        "    else:\n",
        "        # traktujemy wszystko nie-dict jako 'value' (np. string)\n",
        "        return pd.Series({\"value\": elem})\n",
        "\n",
        "# 4. zastosowanie funkcji do kolumny 'attributes' -> nowy DataFrame z kolumnami typu/value ----\n",
        "df5_split = df5_exploded[\"attributes\"].apply(split_attr)\n",
        "\n",
        "# attrs_split ma wiersze z kolumnami takimi jak 'type' i 'value',\n",
        "# a tam gdzie element był tylko stringiem -> kolumna 'value' zawiera tekst, 'type' = NaN\n",
        "\n",
        "# 5. połączenie z resztą kolumn (id) ----\n",
        "df5_final = pd.concat([df5_exploded.drop(columns=[\"attributes\"]), df5_split], axis=1)\n",
        "\n",
        "\n",
        "# Wynik:\n",
        "print(df5_final)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "9qls0eg0bYgY",
        "outputId": "e3e2db7c-8d8b-49a2-b722-d27b1d4a049a",
        "collapsed": true
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "==== CAŁY JSON ====\n",
            "{\n",
            "    \"id\": 1,\n",
            "    \"attributes\": [\n",
            "        \"fast\",\n",
            "        {\n",
            "            \"type\": \"color\",\n",
            "            \"value\": \"red\"\n",
            "        },\n",
            "        \"reliable\",\n",
            "        {\n",
            "            \"type\": \"size\",\n",
            "            \"value\": \"large\"\n",
            "        }\n",
            "    ]\n",
            "}\n",
            "   id     value   type\n",
            "0   1      fast    NaN\n",
            "1   1       red  color\n",
            "2   1  reliable    NaN\n",
            "3   1     large   size\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 7 - Analiza JSON w Python (dane połączone z kilku źródeł, przykład rzadko spotykany)"
      ],
      "metadata": {
        "id": "CFCnYSwJi23I"
      }
    },
    {
      "cell_type": "code",
      "source": [
        " # ---- 0. dane wejściowe ----\n",
        "data5= {\n",
        "    \"metadata\": {\n",
        "        \"source\": \"orders_api\",\n",
        "        \"version\": \"1.0\",\n",
        "        \"timestamp\": \"2024-02-01T12:30:00Z\"\n",
        "    },\n",
        "\n",
        "    \"users_batch_1\": [\n",
        "        {\n",
        "            \"user_id\": 1,\n",
        "            \"name\": \"Adam\",\n",
        "            \"orders\": [\n",
        "                {\"order_id\": 101, \"items\": [\"jabłko\", \"banan\"], \"total\": 25.5},\n",
        "                {\"order_id\": 102, \"items\": [\"gruszka\"], \"total\": 10.0}\n",
        "            ]\n",
        "        }\n",
        "    ],\n",
        "\n",
        "    \"users_batch_2\": [\n",
        "        {\n",
        "            \"user_id\": 2,\n",
        "            \"name\": \"Ewa\",\n",
        "            \"orders\": [\n",
        "                {\"order_id\": 103, \"items\": [\"czekolada\", \"kawa\"], \"total\": 32.0}\n",
        "            ]\n",
        "        }\n",
        "    ],\n",
        "\n",
        "    \"order_info\": [\n",
        "        {\"order_id\": 101, \"shop\": \"sklep_A\", \"date\": \"2024-01-01\"},\n",
        "        {\"order_id\": 102, \"shop\": \"sklep_B\", \"date\": \"2024-01-05\"}\n",
        "    ],\n",
        "\n",
        "    \"order_info_extra\": [\n",
        "        {\"order_id\": 103, \"shop\": \"sklep_A\", \"date\": \"2024-01-08\"},\n",
        "        {\"order_id\": 104, \"shop\": \"sklep_C\", \"date\": \"2024-01-10\"}\n",
        "    ]\n",
        "}\n",
        "\n",
        "#Wyświetlenie JSON w postaci obiektu typu dict o nazwie \"data\"\n",
        "print(\"==== CAŁY JSON ====\")\n",
        "print(json.dumps(data5, indent=4, ensure_ascii=False))"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "collapsed": true,
        "id": "ejY-FZoYjAJ8",
        "outputId": "b19f27b3-6444-4fa7-c93a-7087aeb706b7"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "==== CAŁY JSON ====\n",
            "{\n",
            "    \"metadata\": {\n",
            "        \"source\": \"orders_api\",\n",
            "        \"version\": \"1.0\",\n",
            "        \"timestamp\": \"2024-02-01T12:30:00Z\"\n",
            "    },\n",
            "    \"users_batch_1\": [\n",
            "        {\n",
            "            \"user_id\": 1,\n",
            "            \"name\": \"Adam\",\n",
            "            \"orders\": [\n",
            "                {\n",
            "                    \"order_id\": 101,\n",
            "                    \"items\": [\n",
            "                        \"jabłko\",\n",
            "                        \"banan\"\n",
            "                    ],\n",
            "                    \"total\": 25.5\n",
            "                },\n",
            "                {\n",
            "                    \"order_id\": 102,\n",
            "                    \"items\": [\n",
            "                        \"gruszka\"\n",
            "                    ],\n",
            "                    \"total\": 10.0\n",
            "                }\n",
            "            ]\n",
            "        }\n",
            "    ],\n",
            "    \"users_batch_2\": [\n",
            "        {\n",
            "            \"user_id\": 2,\n",
            "            \"name\": \"Ewa\",\n",
            "            \"orders\": [\n",
            "                {\n",
            "                    \"order_id\": 103,\n",
            "                    \"items\": [\n",
            "                        \"czekolada\",\n",
            "                        \"kawa\"\n",
            "                    ],\n",
            "                    \"total\": 32.0\n",
            "                }\n",
            "            ]\n",
            "        }\n",
            "    ],\n",
            "    \"order_info\": [\n",
            "        {\n",
            "            \"order_id\": 101,\n",
            "            \"shop\": \"sklep_A\",\n",
            "            \"date\": \"2024-01-01\"\n",
            "        },\n",
            "        {\n",
            "            \"order_id\": 102,\n",
            "            \"shop\": \"sklep_B\",\n",
            "            \"date\": \"2024-01-05\"\n",
            "        }\n",
            "    ],\n",
            "    \"order_info_extra\": [\n",
            "        {\n",
            "            \"order_id\": 103,\n",
            "            \"shop\": \"sklep_A\",\n",
            "            \"date\": \"2024-01-08\"\n",
            "        },\n",
            "        {\n",
            "            \"order_id\": 104,\n",
            "            \"shop\": \"sklep_C\",\n",
            "            \"date\": \"2024-01-10\"\n",
            "        }\n",
            "    ]\n",
            "}\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# Import bibliotek\n",
        "import pandas as pd\n",
        "from pandas import json_normalize\n",
        "\n",
        "\n",
        "# -----Etap 1--------------------\n",
        "# 1️⃣ Spłaszczenie batchy użytkowników\n",
        "# Tworzymy DataFrame dla każdego batcha\n",
        "df_batch1 = pd.json_normalize(data5['users_batch_1'], record_path='orders', meta=['user_id', 'name'])\n",
        "df_batch2 = pd.json_normalize(data5['users_batch_2'], record_path='orders', meta=['user_id', 'name'])\n",
        "\n",
        "# Łączenie batchy po wierszach\n",
        "df_users = pd.concat([df_batch1, df_batch2], axis=0, ignore_index=True)\n",
        "print()\n",
        "print(\"uzytkownicy\")\n",
        "print(df_users)\n",
        "print()\n",
        "\n",
        "# -------------------------\n",
        "# 2️⃣ Spłaszczenie listy items\n",
        "# -------------------------\n",
        "df_users = df_users.explode('items').reset_index(drop=True)\n",
        "print()\n",
        "print(\"uzytkownicy\")\n",
        "print(df_users)\n",
        "print()\n",
        "\n",
        "# -----Etap 2--------------------\n",
        "# 3️⃣ Spłaszczenie order_info\n",
        "# -------------------------\n",
        "df_order1 = pd.json_normalize(data5[\"order_info\"])\n",
        "df_order2 = pd.json_normalize(data5[\"order_info_extra\"])\n",
        "df_orders = pd.concat([df_order1, df_order2], axis=0, ignore_index=True)\n",
        "print(\"zamowienia\")\n",
        "print(df_users)\n",
        "print()\n",
        "print(\"zamowienia\")\n",
        "print(df_orders)\n",
        "print()\n",
        "\n",
        "\n",
        "# -------------------------\n",
        "# 4️⃣ Połączenie użytkowników z informacjami o zamówieniach\n",
        "# -------------------------\n",
        "df_final = df_users.merge(df_orders, on='order_id', how='left')\n",
        "print()\n",
        "print(\"gotowe\")\n",
        "print(df_final)\n",
        "print()\n",
        "\n",
        "# -------------------------\n",
        "# 5️⃣ Dodanie metadata do każdej linijki\n",
        "# -------------------------\n",
        "for key, value in data5['metadata'].items():\n",
        "    df_final[key] = value\n",
        "\n",
        "# -------------------------\n",
        "# 6️⃣ Wyświetlenie końcowego DataFrame\n",
        "# -------------------------\n",
        "print()\n",
        "print(\"koncowy data frame\")\n",
        "print(df_final)\n",
        "print()"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "O7mGrjqJma94",
        "outputId": "23eea21c-7f37-4b1e-fa11-d5ae409e3c1a"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "uzytkownicy\n",
            "   order_id              items  total user_id  name\n",
            "0       101    [jabłko, banan]   25.5       1  Adam\n",
            "1       102          [gruszka]   10.0       1  Adam\n",
            "2       103  [czekolada, kawa]   32.0       2   Ewa\n",
            "\n",
            "\n",
            "uzytkownicy\n",
            "   order_id      items  total user_id  name\n",
            "0       101     jabłko   25.5       1  Adam\n",
            "1       101      banan   25.5       1  Adam\n",
            "2       102    gruszka   10.0       1  Adam\n",
            "3       103  czekolada   32.0       2   Ewa\n",
            "4       103       kawa   32.0       2   Ewa\n",
            "\n",
            "zamowienia\n",
            "   order_id      items  total user_id  name\n",
            "0       101     jabłko   25.5       1  Adam\n",
            "1       101      banan   25.5       1  Adam\n",
            "2       102    gruszka   10.0       1  Adam\n",
            "3       103  czekolada   32.0       2   Ewa\n",
            "4       103       kawa   32.0       2   Ewa\n",
            "\n",
            "zamowienia\n",
            "   order_id     shop        date\n",
            "0       101  sklep_A  2024-01-01\n",
            "1       102  sklep_B  2024-01-05\n",
            "2       103  sklep_A  2024-01-08\n",
            "3       104  sklep_C  2024-01-10\n",
            "\n",
            "\n",
            "gotowe\n",
            "   order_id      items  total user_id  name     shop        date\n",
            "0       101     jabłko   25.5       1  Adam  sklep_A  2024-01-01\n",
            "1       101      banan   25.5       1  Adam  sklep_A  2024-01-01\n",
            "2       102    gruszka   10.0       1  Adam  sklep_B  2024-01-05\n",
            "3       103  czekolada   32.0       2   Ewa  sklep_A  2024-01-08\n",
            "4       103       kawa   32.0       2   Ewa  sklep_A  2024-01-08\n",
            "\n",
            "\n",
            "koncowy data frame\n",
            "   order_id      items  total user_id  name     shop        date      source  \\\n",
            "0       101     jabłko   25.5       1  Adam  sklep_A  2024-01-01  orders_api   \n",
            "1       101      banan   25.5       1  Adam  sklep_A  2024-01-01  orders_api   \n",
            "2       102    gruszka   10.0       1  Adam  sklep_B  2024-01-05  orders_api   \n",
            "3       103  czekolada   32.0       2   Ewa  sklep_A  2024-01-08  orders_api   \n",
            "4       103       kawa   32.0       2   Ewa  sklep_A  2024-01-08  orders_api   \n",
            "\n",
            "  version             timestamp  \n",
            "0     1.0  2024-02-01T12:30:00Z  \n",
            "1     1.0  2024-02-01T12:30:00Z  \n",
            "2     1.0  2024-02-01T12:30:00Z  \n",
            "3     1.0  2024-02-01T12:30:00Z  \n",
            "4     1.0  2024-02-01T12:30:00Z  \n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Przykład 7 - Analiza JSON w Spark"
      ],
      "metadata": {
        "id": "H2ub2-ingU_1"
      }
    },
    {
      "cell_type": "code",
      "source": [
        "# Uruchomienie sesji w Spark\n",
        "from pyspark.sql import SparkSession\n",
        "from pyspark.sql.functions import explode, col\n",
        "\n",
        "spark = SparkSession.builder.getOrCreate()\n",
        "\n",
        "#utworzenie obiektu dict z JSON\n",
        "data5= {\n",
        "    \"metadata\": {\n",
        "        \"source\": \"orders_api\",\n",
        "        \"version\": \"1.0\",\n",
        "        \"timestamp\": \"2024-02-01T12:30:00Z\"\n",
        "    },\n",
        "\n",
        "    \"users_batch_1\": [\n",
        "        {\n",
        "            \"user_id\": 1,\n",
        "            \"name\": \"Adam\",\n",
        "            \"orders\": [\n",
        "                {\"order_id\": 101, \"items\": [\"jabłko\", \"banan\"], \"total\": 25.5},\n",
        "                {\"order_id\": 102, \"items\": [\"gruszka\"], \"total\": 10.0}\n",
        "            ]\n",
        "        }\n",
        "    ],\n",
        "\n",
        "    \"users_batch_2\": [\n",
        "        {\n",
        "            \"user_id\": 2,\n",
        "            \"name\": \"Ewa\",\n",
        "            \"orders\": [\n",
        "                {\"order_id\": 103, \"items\": [\"czekolada\", \"kawa\"], \"total\": 32.0}\n",
        "            ]\n",
        "        }\n",
        "    ],\n",
        "\n",
        "    \"order_info\": [\n",
        "        {\"order_id\": 101, \"shop\": \"sklep_A\", \"date\": \"2024-01-01\"},\n",
        "        {\"order_id\": 102, \"shop\": \"sklep_B\", \"date\": \"2024-01-05\"}\n",
        "    ],\n",
        "\n",
        "    \"order_info_extra\": [\n",
        "        {\"order_id\": 103, \"shop\": \"sklep_A\", \"date\": \"2024-01-08\"},\n",
        "        {\"order_id\": 104, \"shop\": \"sklep_C\", \"date\": \"2024-01-10\"}\n",
        "    ]\n",
        "}\n",
        "\n",
        "#Wyświetlenie JSON w postaci obiektu typu dict o nazwie \"data\"\n",
        "print(\"==== CAŁY JSON ====\")\n",
        "print(json.dumps(data5, indent=4, ensure_ascii=False))\n",
        "\n",
        "# 1. Wczytanie JSON do DataFrame ----\n",
        "import json\n",
        "\n",
        "# RDD z JSON-em\n",
        "rdd = spark.sparkContext.parallelize([json.dumps(data5)])\n",
        "df = spark.read.json(rdd)\n",
        "\n",
        "print(\"=== Oryginalny df ===\")\n",
        "df.printSchema()\n",
        "df.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "collapsed": true,
        "id": "3NknbdH6gXaT",
        "outputId": "b8e2e9bf-30df-4d14-b44b-7be89b959772"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "==== CAŁY JSON ====\n",
            "{\n",
            "    \"metadata\": {\n",
            "        \"source\": \"orders_api\",\n",
            "        \"version\": \"1.0\",\n",
            "        \"timestamp\": \"2024-02-01T12:30:00Z\"\n",
            "    },\n",
            "    \"users_batch_1\": [\n",
            "        {\n",
            "            \"user_id\": 1,\n",
            "            \"name\": \"Adam\",\n",
            "            \"orders\": [\n",
            "                {\n",
            "                    \"order_id\": 101,\n",
            "                    \"items\": [\n",
            "                        \"jabłko\",\n",
            "                        \"banan\"\n",
            "                    ],\n",
            "                    \"total\": 25.5\n",
            "                },\n",
            "                {\n",
            "                    \"order_id\": 102,\n",
            "                    \"items\": [\n",
            "                        \"gruszka\"\n",
            "                    ],\n",
            "                    \"total\": 10.0\n",
            "                }\n",
            "            ]\n",
            "        }\n",
            "    ],\n",
            "    \"users_batch_2\": [\n",
            "        {\n",
            "            \"user_id\": 2,\n",
            "            \"name\": \"Ewa\",\n",
            "            \"orders\": [\n",
            "                {\n",
            "                    \"order_id\": 103,\n",
            "                    \"items\": [\n",
            "                        \"czekolada\",\n",
            "                        \"kawa\"\n",
            "                    ],\n",
            "                    \"total\": 32.0\n",
            "                }\n",
            "            ]\n",
            "        }\n",
            "    ],\n",
            "    \"order_info\": [\n",
            "        {\n",
            "            \"order_id\": 101,\n",
            "            \"shop\": \"sklep_A\",\n",
            "            \"date\": \"2024-01-01\"\n",
            "        },\n",
            "        {\n",
            "            \"order_id\": 102,\n",
            "            \"shop\": \"sklep_B\",\n",
            "            \"date\": \"2024-01-05\"\n",
            "        }\n",
            "    ],\n",
            "    \"order_info_extra\": [\n",
            "        {\n",
            "            \"order_id\": 103,\n",
            "            \"shop\": \"sklep_A\",\n",
            "            \"date\": \"2024-01-08\"\n",
            "        },\n",
            "        {\n",
            "            \"order_id\": 104,\n",
            "            \"shop\": \"sklep_C\",\n",
            "            \"date\": \"2024-01-10\"\n",
            "        }\n",
            "    ]\n",
            "}\n",
            "=== Oryginalny df ===\n",
            "root\n",
            " |-- metadata: struct (nullable = true)\n",
            " |    |-- source: string (nullable = true)\n",
            " |    |-- timestamp: string (nullable = true)\n",
            " |    |-- version: string (nullable = true)\n",
            " |-- order_info: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- date: string (nullable = true)\n",
            " |    |    |-- order_id: long (nullable = true)\n",
            " |    |    |-- shop: string (nullable = true)\n",
            " |-- order_info_extra: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- date: string (nullable = true)\n",
            " |    |    |-- order_id: long (nullable = true)\n",
            " |    |    |-- shop: string (nullable = true)\n",
            " |-- users_batch_1: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- name: string (nullable = true)\n",
            " |    |    |-- orders: array (nullable = true)\n",
            " |    |    |    |-- element: struct (containsNull = true)\n",
            " |    |    |    |    |-- items: array (nullable = true)\n",
            " |    |    |    |    |    |-- element: string (containsNull = true)\n",
            " |    |    |    |    |-- order_id: long (nullable = true)\n",
            " |    |    |    |    |-- total: double (nullable = true)\n",
            " |    |    |-- user_id: long (nullable = true)\n",
            " |-- users_batch_2: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- name: string (nullable = true)\n",
            " |    |    |-- orders: array (nullable = true)\n",
            " |    |    |    |-- element: struct (containsNull = true)\n",
            " |    |    |    |    |-- items: array (nullable = true)\n",
            " |    |    |    |    |    |-- element: string (containsNull = true)\n",
            " |    |    |    |    |-- order_id: long (nullable = true)\n",
            " |    |    |    |    |-- total: double (nullable = true)\n",
            " |    |    |-- user_id: long (nullable = true)\n",
            "\n",
            "+---------------------------------------+--------------------------------------------------------+--------------------------------------------------------+-------------------------------------------------------------------+--------------------------------------------+\n",
            "|metadata                               |order_info                                              |order_info_extra                                        |users_batch_1                                                      |users_batch_2                               |\n",
            "+---------------------------------------+--------------------------------------------------------+--------------------------------------------------------+-------------------------------------------------------------------+--------------------------------------------+\n",
            "|{orders_api, 2024-02-01T12:30:00Z, 1.0}|[{2024-01-01, 101, sklep_A}, {2024-01-05, 102, sklep_B}]|[{2024-01-08, 103, sklep_A}, {2024-01-10, 104, sklep_C}]|[{Adam, [{[jabłko, banan], 101, 25.5}, {[gruszka], 102, 10.0}], 1}]|[{Ewa, [{[czekolada, kawa], 103, 32.0}], 2}]|\n",
            "+---------------------------------------+--------------------------------------------------------+--------------------------------------------------------+-------------------------------------------------------------------+--------------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# 2. Połączenie wszystkich użytkowników w jeden DataFrame ----\n",
        "\n",
        "# Explode batch_1\n",
        "df_users1 = df.select(explode(col(\"users_batch_1\")).alias(\"user\")).select(\n",
        "    col(\"user.user_id\"),\n",
        "    col(\"user.name\"),\n",
        "    col(\"user.orders\")\n",
        ")\n",
        "\n",
        "# Explode batch_2\n",
        "df_users2 = df.select(explode(col(\"users_batch_2\")).alias(\"user\")).select(\n",
        "    col(\"user.user_id\"),\n",
        "    col(\"user.name\"),\n",
        "    col(\"user.orders\")\n",
        ")\n",
        "\n",
        "# Połącz wszystkie batch-e w jeden df\n",
        "df_users = df_users1.union(df_users2)\n",
        "\n",
        "print(\"\\n=== Połączeni użytkownicy ===\")\n",
        "df_users.printSchema()\n",
        "df_users.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "collapsed": true,
        "id": "UB39L0tbgw9f",
        "outputId": "4e957c6d-2793-4e6b-a7ad-2aa4ad3deed2"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "=== Połączeni użytkownicy ===\n",
            "root\n",
            " |-- user_id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- orders: array (nullable = true)\n",
            " |    |-- element: struct (containsNull = true)\n",
            " |    |    |-- items: array (nullable = true)\n",
            " |    |    |    |-- element: string (containsNull = true)\n",
            " |    |    |-- order_id: long (nullable = true)\n",
            " |    |    |-- total: double (nullable = true)\n",
            "\n",
            "+-------+----+------------------------------------------------------+\n",
            "|user_id|name|orders                                                |\n",
            "+-------+----+------------------------------------------------------+\n",
            "|1      |Adam|[{[jabłko, banan], 101, 25.5}, {[gruszka], 102, 10.0}]|\n",
            "|2      |Ewa |[{[czekolada, kawa], 103, 32.0}]                      |\n",
            "+-------+----+------------------------------------------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# ---- 3. Explode orders -> 1 wiersz na order ----\n",
        "df_orders = df_users.withColumn(\"order\", explode(col(\"orders\"))).select(\n",
        "    \"user_id\",\n",
        "    \"name\",\n",
        "    col(\"order.order_id\"),\n",
        "    col(\"order.items\"),\n",
        "    col(\"order.total\")\n",
        ")\n",
        "\n",
        "df_orders.printSchema()\n",
        "df_orders.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "TW4D47MohZSj",
        "outputId": "a78de138-3ef5-4e27-e166-e540cc5b3431"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "root\n",
            " |-- user_id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- order_id: long (nullable = true)\n",
            " |-- items: array (nullable = true)\n",
            " |    |-- element: string (containsNull = true)\n",
            " |-- total: double (nullable = true)\n",
            "\n",
            "+-------+----+--------+-----------------+-----+\n",
            "|user_id|name|order_id|items            |total|\n",
            "+-------+----+--------+-----------------+-----+\n",
            "|1      |Adam|101     |[jabłko, banan]  |25.5 |\n",
            "|1      |Adam|102     |[gruszka]        |10.0 |\n",
            "|2      |Ewa |103     |[czekolada, kawa]|32.0 |\n",
            "+-------+----+--------+-----------------+-----+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# 4. Explode items -> 1 wiersz na każdy produkt ----\n",
        "df_items = df_orders.withColumn(\"item\", explode(col(\"items\"))).drop(\"items\")\n",
        "\n",
        "df_items.printSchema()\n",
        "df_items.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "AJklmXWhhlei",
        "outputId": "d1801887-fdbc-49af-e0ad-242e1f17bd1d"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "root\n",
            " |-- user_id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- order_id: long (nullable = true)\n",
            " |-- total: double (nullable = true)\n",
            " |-- item: string (nullable = true)\n",
            "\n",
            "+-------+----+--------+-----+---------+\n",
            "|user_id|name|order_id|total|item     |\n",
            "+-------+----+--------+-----+---------+\n",
            "|1      |Adam|101     |25.5 |jabłko   |\n",
            "|1      |Adam|101     |25.5 |banan    |\n",
            "|1      |Adam|102     |10.0 |gruszka  |\n",
            "|2      |Ewa |103     |32.0 |czekolada|\n",
            "|2      |Ewa |103     |32.0 |kawa     |\n",
            "+-------+----+--------+-----+---------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# 5. Explode order_info i order_info_extra ----\n",
        "df_order_info = df.select(explode(col(\"order_info\")).alias(\"info\")).select(\n",
        "    col(\"info.order_id\"),\n",
        "    col(\"info.shop\"),\n",
        "    col(\"info.date\")\n",
        ")\n",
        "df_order_info_extra = df.select(explode(col(\"order_info_extra\")).alias(\"info\")).select(\n",
        "    col(\"info.order_id\"),\n",
        "    col(\"info.shop\"),\n",
        "    col(\"info.date\")\n",
        ")\n",
        "df_all_orders_info = df_order_info.union(df_order_info_extra)\n",
        "\n",
        "df_all_orders_info.printSchema()\n",
        "df_all_orders_info.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "CCg-9ATph0Uz",
        "outputId": "18e9bc2c-b882-4ee4-b4db-9d5232c5f799"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "root\n",
            " |-- order_id: long (nullable = true)\n",
            " |-- shop: string (nullable = true)\n",
            " |-- date: string (nullable = true)\n",
            "\n",
            "+--------+-------+----------+\n",
            "|order_id|shop   |date      |\n",
            "+--------+-------+----------+\n",
            "|101     |sklep_A|2024-01-01|\n",
            "|102     |sklep_B|2024-01-05|\n",
            "|103     |sklep_A|2024-01-08|\n",
            "|104     |sklep_C|2024-01-10|\n",
            "+--------+-------+----------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# 6. Join orders z info ----\n",
        "df_final = df_items.join(df_all_orders_info, on=\"order_id\", how=\"left\")\n",
        "\n",
        "print(\"\\n=== Finalny DataFrame z każdym produktem w osobnym wierszu ===\")\n",
        "df_final.printSchema()\n",
        "df_final.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "ndHCXRMxiC4k",
        "outputId": "9d4c3eb7-6cbd-48e0-bf6a-c8f1b62be510"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "\n",
            "=== Finalny DataFrame z każdym produktem w osobnym wierszu ===\n",
            "root\n",
            " |-- order_id: long (nullable = true)\n",
            " |-- user_id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- total: double (nullable = true)\n",
            " |-- item: string (nullable = true)\n",
            " |-- shop: string (nullable = true)\n",
            " |-- date: string (nullable = true)\n",
            "\n",
            "+--------+-------+----+-----+---------+-------+----------+\n",
            "|order_id|user_id|name|total|item     |shop   |date      |\n",
            "+--------+-------+----+-----+---------+-------+----------+\n",
            "|101     |1      |Adam|25.5 |jabłko   |sklep_A|2024-01-01|\n",
            "|101     |1      |Adam|25.5 |banan    |sklep_A|2024-01-01|\n",
            "|102     |1      |Adam|10.0 |gruszka  |sklep_B|2024-01-05|\n",
            "|103     |2      |Ewa |32.0 |czekolada|sklep_A|2024-01-08|\n",
            "|103     |2      |Ewa |32.0 |kawa     |sklep_A|2024-01-08|\n",
            "+--------+-------+----+-----+---------+-------+----------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "code",
      "source": [
        "# 7. Dodajemy metadane ----\n",
        "metadata_cols = df.select(\"metadata.*\").collect()[0]\n",
        "\n",
        "df_final = df_final.withColumn(\"source\", lit(metadata_cols[\"source\"])) \\\n",
        "                  .withColumn(\"version\", lit(metadata_cols[\"version\"])) \\\n",
        "                  .withColumn(\"timestamp\", lit(metadata_cols[\"timestamp\"]))\n",
        "\n",
        "# 8. Wyświetlamy efekt końcowy ----\n",
        "df_final.printSchema()\n",
        "df_final.show(truncate=False)"
      ],
      "metadata": {
        "colab": {
          "base_uri": "https://localhost:8080/"
        },
        "id": "aFk0B5AfiSSm",
        "outputId": "9dd8d2b7-6f84-4c23-b416-0aedcf4c4072"
      },
      "execution_count": null,
      "outputs": [
        {
          "output_type": "stream",
          "name": "stdout",
          "text": [
            "root\n",
            " |-- order_id: long (nullable = true)\n",
            " |-- user_id: long (nullable = true)\n",
            " |-- name: string (nullable = true)\n",
            " |-- total: double (nullable = true)\n",
            " |-- item: string (nullable = true)\n",
            " |-- shop: string (nullable = true)\n",
            " |-- date: string (nullable = true)\n",
            " |-- source: string (nullable = false)\n",
            " |-- version: string (nullable = false)\n",
            " |-- timestamp: string (nullable = false)\n",
            "\n",
            "+--------+-------+----+-----+---------+-------+----------+----------+-------+--------------------+\n",
            "|order_id|user_id|name|total|item     |shop   |date      |source    |version|timestamp           |\n",
            "+--------+-------+----+-----+---------+-------+----------+----------+-------+--------------------+\n",
            "|101     |1      |Adam|25.5 |jabłko   |sklep_A|2024-01-01|orders_api|1.0    |2024-02-01T12:30:00Z|\n",
            "|101     |1      |Adam|25.5 |banan    |sklep_A|2024-01-01|orders_api|1.0    |2024-02-01T12:30:00Z|\n",
            "|102     |1      |Adam|10.0 |gruszka  |sklep_B|2024-01-05|orders_api|1.0    |2024-02-01T12:30:00Z|\n",
            "|103     |2      |Ewa |32.0 |czekolada|sklep_A|2024-01-08|orders_api|1.0    |2024-02-01T12:30:00Z|\n",
            "|103     |2      |Ewa |32.0 |kawa     |sklep_A|2024-01-08|orders_api|1.0    |2024-02-01T12:30:00Z|\n",
            "+--------+-------+----+-----+---------+-------+----------+----------+-------+--------------------+\n",
            "\n"
          ]
        }
      ]
    },
    {
      "cell_type": "markdown",
      "source": [
        "#Zadanie do samodzielnej pracy - Spłaszczenie JSON w Python i Spark"
      ],
      "metadata": {
        "id": "GBOmv8ymkTPW"
      }
    },
    {
      "cell_type": "markdown",
      "source": [
        "Wczytać plik JSON o nazwie \"orders_stationery.json\" i przeprowadzić jego spłaszenie na obiekt Data Frame, zarówno w Python, jak i w Spark"
      ],
      "metadata": {
        "id": "-W1X5YVQkg2p"
      }
    }
  ]
}