
import React, {
  useState,
  useEffect,
  useCallback,
  createContext,
  useContext
} from 'react';

import {
  View,
  Text,
  TextInput,
  TouchableOpacity,
  ScrollView,
  Image,
  ActivityIndicator,
  RefreshControl,
  Alert,
  Linking,
  StyleSheet
} from 'react-native';

import * as SecureStore from 'expo-secure-store';
import * as ImagePicker from 'expo-image-picker';
import * as ImageManipulator from 'expo-image-manipulator';

import { File } from 'expo-file-system';
import { fetch as expoFetch } from 'expo/fetch';

import {
  NavigationContainer,
  useFocusEffect
} from '@react-navigation/native';

import {
  createNativeStackNavigator
} from '@react-navigation/native-stack';

import {
  SafeAreaProvider,
  SafeAreaView
} from 'react-native-safe-area-context';

const C = createContext();
const Stack = createNativeStackNavigator();

const purple = '#28164d';
const yellow = '#ffd447';
const SERVER = 'http://172.20.10.2:8000';

// BUTTON

function Btn({ title, onPress, secondary, danger, disabled }) {
  return (
    <TouchableOpacity
      disabled={disabled}
      onPress={onPress}
      style={[
        s.btn,
        secondary && s.secondary,
        danger && s.danger,
        disabled && { opacity: 0.5 }
      ]}
    >
      <Text style={[
        s.btnText,
        secondary && { color: purple },
        danger && { color: '#b42335' }
      ]}>
        {title}
      </Text>
    </TouchableOpacity>
  );
}

// INPUT FIELD

function Field({ label, ...props }) {
  return (
    <View>
      <Text style={s.label}>{label}</Text>

      <TextInput
        placeholderTextColor="#82798f"
        {...props}
        style={[
          s.input,
          props.multiline && s.textarea
        ]}
      />
    </View>
  );
}

// PROFILE PICTURE

function Photo({ member, size = 95 }) {
  const [failed, F] = useState(false);

  useEffect(() => {
    F(false);
  }, [member.photo_url]);

  return member.photo_url && !failed ? (
    <Image
      source={{ uri: member.photo_url }}
      onError={() => F(true)}
      style={[
        s.photo,
        { width: size, height: size }
      ]}
    />
  ) : (
    <View style={[
      s.avatar,
      { width: size, height: size }
    ]}>
      <Text style={[
        s.initial,
        { fontSize: size / 3 }
      ]}>
        {member.fullname?.[0]?.toUpperCase() || '?'}
      </Text>
    </View>
  );
}

// SOCIAL LINKS

function SocialLinks({ member }) {
  const links = [
    ['Facebook', 'facebook_url'],
    ['GitHub', 'github_url'],
    ['LinkedIn', 'linkedin_url']
  ].filter(([name, key]) => member[key]);

  return (
    <View style={s.wrap}>
      {links.length ? links.map(([name, key]) => (
        <TouchableOpacity
          key={key}
          style={s.social}
          onPress={() =>
            Linking.openURL(member[key]).catch(() =>
              Alert.alert('Unable to open link')
            )
          }
        >
          <Text style={s.socialText}>
            {name}
          </Text>
        </TouchableOpacity>
      )) : (
        <Text style={s.muted}>
          No social links added yet.
        </Text>
      )}
    </View>
  );
}

// IMAGE PICKER AND JPEG CONVERSION

async function pickPhoto() {
  const permission =
    await ImagePicker.requestMediaLibraryPermissionsAsync();

  if (!permission.granted) {
    throw Error('Please allow access to your photo gallery.');
  }

  const result =
    await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ['images'],
      allowsEditing: true,
      aspect: [1, 1],
      quality: 1
    });

  if (result.canceled) return null;

  const asset = result.assets[0];
  const actions = [];

  if (Math.max(asset.width, asset.height) > 1080) {
    actions.push({
      resize: asset.width >= asset.height
        ? { width: 1080 }
        : { height: 1080 }
    });
  }

  const converted =
    await ImageManipulator.manipulateAsync(
      asset.uri,
      actions,
      {
        compress: 0.7,
        format: ImageManipulator.SaveFormat.JPEG
      }
    );

  const file = new File(converted.uri);

  if (!file.exists || !file.size) {
    throw Error('Selected image file could not be read.');
  }

  if (file.size > 5 * 1024 * 1024) {
    throw Error('Image must be smaller than 5 MB.');
  }

  return {
    uri: converted.uri,
    fileName: 'profile.jpg',
    mimeType: 'image/jpeg'
  };
}

// NEW PHOTO UPLOAD METHOD

function photoForm(asset) {
  const file = new File(asset.uri);

  if (!file.exists || !file.size) {
    throw Error('Image file does not exist or is empty.');
  }

  const form = new FormData();

  form.append('photo', file);

  return form;
}

// DELETE MEMBER

function confirmDelete(member, api, onSuccess) {
  Alert.alert(
    'Delete Member?',
    `Remove ${member.fullname} from the website and mobile app?`,
    [
      {
        text: 'Cancel',
        style: 'cancel'
      },
      {
        text: 'Delete',
        style: 'destructive',

        onPress: async () => {
          try {
            await api(
              `/members/${member.id}`,
              'DELETE'
            );

            onSuccess();

          } catch (e) {
            Alert.alert(
              'Delete failed',
              e.message
            );
          }
        }
      }
    ]
  );
}

// LOGIN SCREEN

function Login() {
  const { signIn, base, setBase } = useContext(C);

  const [email, E] = useState('');
  const [password, P] = useState('');
  const [busy, B] = useState(false);
  const [err, X] = useState('');

  async function submit() {
    B(true);
    X('');

    try {
      await signIn(
        email.trim(),
        password
      );

    } catch (e) {
      X(e.message);

    } finally {
      B(false);
    }
  }

  return (
    <SafeAreaView style={s.safe}>
      <ScrollView
        contentContainerStyle={s.loginPage}
        keyboardShouldPersistTaps="handled"
      >

        <View style={s.hero}>
          <Text style={s.kicker}>
            ITM112 × FREE ELEC 104
          </Text>

          <Text style={s.heroTitle}>
            Teamyong.
          </Text>

          <Text style={s.heroText}>
            One team. One workspace.
          </Text>
        </View>

        <View style={s.card}>
          <Text style={s.title}>
            Welcome Back!
          </Text>

          <Text style={s.muted}>
            Sign in to manage your team.
          </Text>

          <Field
            label="Email Address"
            value={email}
            onChangeText={E}
            autoCapitalize="none"
            keyboardType="email-address"
            placeholder="Enter your email"
          />

          <Field
            label="Password"
            value={password}
            onChangeText={P}
            secureTextEntry
            placeholder="Enter your password"
          />

          {err ? (
            <Text style={s.error}>{err}</Text>
          ) : null}

          <Btn
            title={busy ? 'Signing in...' : 'Sign In'}
            onPress={submit}
            disabled={busy}
          />

          <Field
            label="Server URL"
            value={base}
            onChangeText={setBase}
            autoCapitalize="none"
            autoCorrect={false}
          />
        </View>

        <Text style={s.footer}>
          Teamyong © 2026
        </Text>

      </ScrollView>
    </SafeAreaView>
  );
}

// MEMBER DIRECTORY

function Directory({ navigation }) {
  const { api, signOut } = useContext(C);

  const [rows, R] = useState([]);
  const [busy, B] = useState(true);
  const [err, E] = useState('');
  const [query, Q] = useState('');

  const load = useCallback(async () => {
    B(true);
    E('');

    try {
      R(await api('/members'));

    } catch (e) {
      E(e.message);

    } finally {
      B(false);
    }
  }, [api]);

  useFocusEffect(useCallback(() => {
    load();

    const timer = setInterval(() => {
      api('/members')
        .then(R)
        .catch(() => {});
    }, 15000);

    return () => clearInterval(timer);

  }, [load, api]));

  const filtered = rows.filter(member =>
    member.fullname
      .toLowerCase()
      .includes(query.toLowerCase())
  );

  return (
    <ScrollView
      contentContainerStyle={s.page}
      refreshControl={
        <RefreshControl
          refreshing={busy}
          onRefresh={load}
        />
      }
    >

      <View style={s.hero}>
        <Text style={s.kicker}>
          ABOUT US
        </Text>

        <Text style={s.heroTitle}>
          Meet Our Team
        </Text>

        <Text style={s.heroText}>
          Get to know the people behind Teamyong.
        </Text>

        <Btn
          title="+ Add Member"
          secondary
          onPress={() =>
            navigation.navigate('Edit')
          }
        />
      </View>

      <TextInput
        style={s.input}
        placeholder="Search members..."
        placeholderTextColor="#82798f"
        value={query}
        onChangeText={Q}
      />

      {busy && (
        <ActivityIndicator color={purple} />
      )}

      {err ? (
        <Text style={s.error}>{err}</Text>
      ) : null}

      {!busy && !filtered.length && !err && (
        <Text style={s.muted}>
          No members found.
        </Text>
      )}

      {filtered.map(member => (
        <View key={member.id} style={s.card}>

          <View style={s.profileHeader}>
            <Photo member={member} />

            <View style={{ flex: 1 }}>
              <Text style={s.name}>
                {member.fullname}
              </Text>

              <Text style={s.position}>
                {member.position}
              </Text>

              <Text style={s.muted}>
                {member.course}
              </Text>

              <Text style={s.bio}>
                {member.bio ||
                  'No introduction added yet.'}
              </Text>
            </View>
          </View>

          <SocialLinks member={member} />

          <View style={s.line} />

          <Btn
            title="View Profile"
            secondary
            onPress={() =>
              navigation.navigate('Profile', {
                id: member.id
              })
            }
          />

          <View style={s.row}>

            <View style={{ flex: 1 }}>
              <Btn
                title="Edit Profile"
                onPress={() =>
                  navigation.navigate('Edit', {
                    member
                  })
                }
              />
            </View>

            <View style={{ flex: 1 }}>
              <Btn
                title="Delete"
                danger
                onPress={() =>
                  confirmDelete(
                    member,
                    api,
                    load
                  )
                }
              />
            </View>

          </View>
        </View>
      ))}

      <Btn
        title="Logout"
        secondary
        onPress={() =>
          signOut().catch(e =>
            Alert.alert(
              'Logout failed',
              e.message
            )
          )
        }
      />

      <Text style={s.footer}>
        Teamyong © 2026
      </Text>

    </ScrollView>
  );
}

// MEMBER PROFILE SCREEN

function Profile({ route, navigation }) {
  const { api } = useContext(C);

  const [member, M] = useState(null);
  const [err, E] = useState('');
  const [busy, B] = useState(false);

  const load = useCallback(async () => {
    try {
      E('');

      M(await api(
        `/members/${route.params.id}`
      ));

    } catch (e) {
      E(e.message);
    }

  }, [api, route.params.id]);

  useFocusEffect(useCallback(() => {
    load();
  }, [load]));

  async function changePhoto() {
    B(true);

    try {
      const asset = await pickPhoto();

      if (!asset) return;

      const updated = await api(
        `/members/${member.id}/photo`,
        'POST',
        photoForm(asset)
      );

      M(updated);

      Alert.alert(
        'Success',
        'Profile picture updated.'
      );

    } catch (e) {
      Alert.alert(
        'Upload failed',
        e.message
      );

    } finally {
      B(false);
    }
  }

  if (!member) {
    return (
      <View style={s.page}>

        {err ? (
          <Text style={s.error}>
            {err}
          </Text>
        ) : (
          <ActivityIndicator color={purple} />
        )}

        <Btn
          title="Retry"
          onPress={load}
        />

      </View>
    );
  }

  return (
    <ScrollView contentContainerStyle={s.page}>

      <View style={s.hero}>
        <Text style={s.kicker}>
          TEAMYONG
        </Text>

        <Text style={s.heroTitle}>
          Member Profile
        </Text>
      </View>

      <View style={s.card}>

        <View style={s.center}>

          <Photo
            member={member}
            size={145}
          />

          <Text style={s.title}>
            {member.fullname}
          </Text>

          <Text style={s.position}>
            {member.position}
          </Text>

          <Text style={s.muted}>
            {member.course}
          </Text>

        </View>

        <View style={s.line} />

        <Text style={s.label}>
          About Me
        </Text>

        <Text style={s.bio}>
          {member.bio ||
            'No introduction added yet.'}
        </Text>

        <SocialLinks member={member} />

        <Btn
          title={
            busy
              ? 'Uploading...'
              : 'Change Profile Picture'
          }
          secondary
          disabled={busy}
          onPress={changePhoto}
        />

        <Btn
          title="Edit Profile"
          disabled={busy}
          onPress={() =>
            navigation.navigate('Edit', {
              member
            })
          }
        />

        <Btn
          title="Delete Member"
          danger
          disabled={busy}
          onPress={() =>
            confirmDelete(
              member,
              api,
              () => navigation.goBack()
            )
          }
        />

      </View>

    </ScrollView>
  );
}

// ADD AND EDIT MEMBER FIELDS

const fields = [
  ['fullname', 'Full Name'],
  ['position', 'Position'],
  ['course', 'Course'],
  ['bio', 'Short Introduction'],
  ['facebook_url', 'Facebook URL'],
  ['github_url', 'GitHub URL'],
  ['linkedin_url', 'LinkedIn URL']
];

// ADD AND EDIT SCREEN

function Edit({ route, navigation }) {
  const { api } = useContext(C);

  const old = route.params?.member;

  const [data, D] = useState(old || {
    fullname: '',
    position: 'Member',
    course: 'BSIT'
  });

  const [photo, P] = useState(null);
  const [busy, B] = useState(false);
  const [picking, setPicking] = useState(false);
  const [err, E] = useState('');

  async function choosePhoto() {
    setPicking(true);
    E('');

    try {
      const asset = await pickPhoto();

      if (asset) {
        P(asset);
      }

    } catch (e) {
      E(e.message);

    } finally {
      setPicking(false);
    }
  }

  async function save() {
    B(true);
    E('');

    try {
      const payload = Object.fromEntries(
        fields.map(([key]) => [
          key,
          data[key]?.trim() || null
        ])
      );

      if (
        !payload.fullname ||
        !payload.position ||
        !payload.course
      ) {
        throw Error(
          'Please complete the required fields.'
        );
      }

      const member = await api(
        '/members' + (old ? `/${old.id}` : ''),
        old ? 'PUT' : 'POST',
        payload
      );

      if (photo) {
        try {
          await api(
            `/members/${member.id}/photo`,
            'POST',
            photoForm(photo)
          );

        } catch (e) {
          Alert.alert(
            'Member saved',
            'Photo upload failed: ' +
            e.message +
            '\n\nYou can retry from the member profile.'
          );

          navigation.goBack();
          return;
        }
      }

      Alert.alert(
        'Success',
        old
          ? 'Profile updated successfully.'
          : 'Member added successfully.'
      );

      navigation.goBack();

    } catch (e) {
      E(e.message);

    } finally {
      B(false);
    }
  }

  return (
    <ScrollView
      contentContainerStyle={s.page}
      keyboardShouldPersistTaps="handled"
    >

      <View style={s.hero}>
        <Text style={s.kicker}>
          TEAMYONG
        </Text>

        <Text style={s.heroTitle}>
          {old ? 'Edit Profile' : 'Add Member'}
        </Text>
      </View>

      <View style={s.card}>

        <View style={s.center}>

          <Photo
            member={{
              ...data,
              photo_url:
                photo?.uri || data.photo_url
            }}
            size={120}
          />

          <Btn
            title={
              picking
                ? 'Preparing picture...'
                : 'Choose Profile Picture'
            }
            secondary
            disabled={busy || picking}
            onPress={choosePhoto}
          />

          {photo && (
            <Text style={s.muted}>
              Picture ready to upload.
            </Text>
          )}

        </View>

        {fields.map(([key, label]) => (
          <Field
            key={key}
            label={label}
            value={data[key] || ''}

            onChangeText={value =>
              D(previous => ({
                ...previous,
                [key]: value
              }))
            }

            autoCapitalize={
              key.endsWith('_url')
                ? 'none'
                : 'sentences'
            }

            multiline={key === 'bio'}

            keyboardType={
              key.endsWith('_url')
                ? 'url'
                : 'default'
            }

            editable={!busy}
          />
        ))}

        {err ? (
          <Text style={s.error}>
            {err}
          </Text>
        ) : null}

        <Btn
          title={busy ? 'Saving...' : 'Save Member'}
          disabled={busy || picking}
          onPress={save}
        />

        <Btn
          title="Cancel"
          secondary
          disabled={busy || picking}
          onPress={() => navigation.goBack()}
        />

      </View>

    </ScrollView>
  );
}

// API AND AUTHENTICATION

export default function App() {
  const [base, setBase] = useState(SERVER);
  const [token, T] = useState('');
  const [user, U] = useState(null);
  const [ready, R] = useState(false);

  const request = useCallback(async (
    path,
    method = 'GET',
    body,
    auth = token
  ) => {

    const url = base.trim()
      .replace(/\/+$/, '')
      .replace(/\/api$/, '');

    if (!/^https?:\/\//i.test(url)) {
      throw Error(
        'Please enter a valid Laravel server URL.'
      );
    }

    const multipart = body instanceof FormData;

    const headers = {
      Accept: 'application/json',

      ...(auth
        ? { Authorization: `Bearer ${auth}` }
        : {}),

      ...(body && !multipart
        ? { 'Content-Type': 'application/json' }
        : {})
    };

    let res;

    try {

      // Use Expo Fetch only for file uploads.
      // Keep ordinary JSON requests unchanged.

      const sendRequest = multipart
        ? expoFetch
        : fetch;

      res = await sendRequest(
        url + '/api' + path,
        {
          method,
          headers,

          ...(body ? {
            body: multipart
              ? body
              : JSON.stringify(body)
          } : {})
        }
      );

    } catch (e) {

      if (multipart) {
        throw Error(
          'Image upload connection failed: ' +
          (e.message || String(e))
        );
      }

      throw Error(
        'Cannot connect to Laravel. ' +
        'Check your Wi-Fi and server.'
      );
    }

    if (res.status === 204) {
      return null;
    }

    let json;

    try {
      json = await res.json();

    } catch {
      throw Error(
        `Invalid server response (HTTP ${res.status}).`
      );
    }

    if (!res.ok) {

      if (res.status === 401 && auth) {
        await SecureStore.deleteItemAsync('session');

        T('');
        U(null);
      }

      const message = json.errors
        ? Object.values(json.errors)
            .flat()
            .join('\n')
        : json.message || 'Request failed.';

      throw Error(
        `HTTP ${res.status}: ${message}`
      );
    }

    return json;

  }, [base, token]);

  // RESTORE LOGIN SESSION

  useEffect(() => {
    (async () => {
      try {
        const saved =
          await SecureStore.getItemAsync('session');

       if (saved) {
  const session = JSON.parse(saved);

  setBase(SERVER);
  T(session.token);
  U(session.user);
}

      } catch {
        T('');
        U(null);

      } finally {
        R(true);
      }
    })();
  }, []);

  // SIGN IN

  async function signIn(email, password) {
    const session = await request(
      '/login',
      'POST',
      { email, password },
      ''
    );

    await SecureStore.setItemAsync(
      'session',
      JSON.stringify({
        ...session,
        base
      })
    );

    T(session.token);
    U(session.user);
  }

  // SIGN OUT

  async function signOut() {
    await request(
      '/logout',
      'POST'
    );

    await SecureStore.deleteItemAsync(
      'session'
    );

    T('');
    U(null);
  }

  if (!ready) {
    return (
      <ActivityIndicator
        style={{ flex: 1 }}
        color={purple}
      />
    );
  }

  // NAVIGATION

  return (
    <SafeAreaProvider>

      <C.Provider value={{
        base,
        setBase,
        api: request,
        user,
        signIn,
        signOut
      }}>

        <NavigationContainer>

          <Stack.Navigator
            screenOptions={{
              headerStyle: {
                backgroundColor: purple
              },

              headerTintColor: yellow,

              headerTitleStyle: {
                fontWeight: '800'
              },

              contentStyle: {
                backgroundColor: '#f8f7fc'
              }
            }}
          >

            {token ? (
              <>

                <Stack.Screen
                  name="Directory"
                  component={Directory}
                  options={{
                    title: 'Teamyong'
                  }}
                />

                <Stack.Screen
                  name="Profile"
                  component={Profile}
                  options={{
                    title: 'Member Profile'
                  }}
                />

                <Stack.Screen
                  name="Edit"
                  component={Edit}

                  options={({ route }) => ({
                    title: route.params?.member
                      ? 'Edit Profile'
                      : 'Add Member'
                  })}
                />

              </>
            ) : (

              <Stack.Screen
                name="Login"
                component={Login}
                options={{
                  headerShown: false
                }}
              />

            )}

          </Stack.Navigator>

        </NavigationContainer>

      </C.Provider>

    </SafeAreaProvider>
  );
}

// PURPLE AND YELLOW DESIGN

const s = StyleSheet.create({

  safe: {
    flex: 1,
    backgroundColor: '#f8f7fc'
  },

  page: {
    padding: 18,
    gap: 16,
    paddingBottom: 40
  },

  loginPage: {
    flexGrow: 1,
    justifyContent: 'center',
    padding: 22,
    gap: 20
  },

  hero: {
    backgroundColor: purple,
    borderRadius: 20,
    padding: 24,
    gap: 12
  },

  kicker: {
    color: yellow,
    fontSize: 11,
    fontWeight: '800',
    letterSpacing: 1.5
  },

  heroTitle: {
    fontSize: 30,
    color: 'white',
    fontWeight: '800'
  },

  heroText: {
    color: '#e5d9ff',
    lineHeight: 22
  },

  title: {
    fontSize: 24,
    fontWeight: '800',
    color: purple
  },

  name: {
    fontSize: 18,
    fontWeight: '800',
    color: purple
  },

  position: {
    color: '#6941c6',
    fontWeight: '700',
    marginTop: 5
  },

  muted: {
    color: '#70657e',
    fontSize: 13,
    marginTop: 4
  },

  bio: {
    color: '#51485d',
    fontSize: 13,
    lineHeight: 21,
    marginTop: 7
  },

  row: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10
  },

  wrap: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8
  },

  profileHeader: {
    flexDirection: 'row',
    alignItems: 'flex-start',
    gap: 14
  },

  center: {
    alignItems: 'center',
    gap: 10
  },

  card: {
    backgroundColor: 'white',
    borderRadius: 18,
    padding: 16,
    gap: 14,
    borderWidth: 1,
    borderColor: '#e5dff2'
  },

  photo: {
    borderRadius: 12,
    borderWidth: 2,
    borderColor: yellow,
    backgroundColor: '#eee7ff'
  },

  avatar: {
    backgroundColor: '#eee7ff',
    borderRadius: 12,
    borderWidth: 2,
    borderColor: yellow,
    alignItems: 'center',
    justifyContent: 'center'
  },

  initial: {
    color: purple,
    fontWeight: '800'
  },

  btn: {
    backgroundColor: '#6941c6',
    borderRadius: 10,
    padding: 13
  },

  btnText: {
    color: 'white',
    fontWeight: '700',
    textAlign: 'center'
  },

  secondary: {
    backgroundColor: yellow
  },

  danger: {
    backgroundColor: '#ffe5e8'
  },

  social: {
    backgroundColor: '#eee7ff',
    paddingHorizontal: 12,
    paddingVertical: 8,
    borderRadius: 8
  },

  socialText: {
    color: purple,
    fontSize: 12,
    fontWeight: '700'
  },

  input: {
    backgroundColor: 'white',
    borderWidth: 1,
    borderColor: '#ddd4ed',
    borderRadius: 10,
    padding: 13,
    color: purple
  },

  textarea: {
    minHeight: 100,
    textAlignVertical: 'top'
  },

  label: {
    fontWeight: '700',
    color: purple,
    marginBottom: 7
  },

  line: {
    height: 1,
    backgroundColor: '#eee7f5'
  },

  error: {
    color: '#a32636',
    backgroundColor: '#ffe9e9',
    padding: 12,
    borderRadius: 10
  },

  footer: {
    color: '#82798f',
    textAlign: 'center',
    fontSize: 12,
    marginTop: 10
  }

});
